<?php

namespace App\Services\WooCommerce;

use App\Models\Customer;
use App\Models\HistoricalOrder;
use App\Models\HistoricalOrderItem;
use App\Models\ImportBatch;
use App\Models\ImportError;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductImage;
use App\Models\ProductVariation;
use App\Models\Redirect;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use PDO;
use RuntimeException;
use Throwable;

class WooCommerceImporter
{
    private PDO $wp;

    private string $prefix;

    private string $uploadsPath;

    private ?ImportBatch $batch = null;

    /** @var null|callable(string): void */
    private $progress = null;

    public function import(?callable $progress = null): ImportBatch
    {
        $this->progress = $progress;
        $this->prefix = (string) config('woocommerce.source.prefix', 'wp_');
        $this->uploadsPath = rtrim((string) config('woocommerce.uploads_path'), "\\/");

        $this->batch = ImportBatch::create([
            'type' => 'woocommerce',
            'status' => 'running',
            'started_at' => now(),
            'meta' => [
                'source_database' => config('woocommerce.source.database'),
                'source_prefix' => $this->prefix,
                'uploads_path' => $this->uploadsPath,
            ],
        ]);

        DB::connection()->disableQueryLog();

        try {
            $this->connect();
            $this->ensureSourceTables();

            $sourceCounts = $this->sourceCounts();
            $this->batch->update($sourceCounts);

            $this->tell('Importing product categories...');
            $this->importCategories();

            $this->tell('Loading WooCommerce order metadata...');
            $orderMeta = $this->loadOrderMeta();

            $this->tell('Importing products, product images, and variations...');
            $this->importProducts();

            $this->tell('Importing customers...');
            $this->importCustomers($orderMeta);

            $this->tell('Importing historical orders and order items...');
            $this->importHistoricalOrders($orderMeta);

            $this->finishBatch('completed');
            $this->writeArtifacts();

            return $this->batch->refresh();
        } catch (Throwable $exception) {
            $this->logImportIssue('import', null, $exception->getMessage(), 'error', [
                'class' => $exception::class,
                'trace' => Str::limit($exception->getTraceAsString(), 4000),
            ]);

            $this->finishBatch('failed');
            $this->writeArtifacts();

            throw $exception;
        }
    }

    private function connect(): void
    {
        $source = config('woocommerce.source');
        $host = (string) $source['host'];
        $port = (int) $source['port'];
        $database = (string) $source['database'];
        $charset = (string) $source['charset'];

        $dsn = "mysql:host={$host};port={$port};dbname={$database};charset={$charset}";

        $this->wp = new PDO($dsn, (string) $source['username'], (string) $source['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    private function ensureSourceTables(): void
    {
        foreach ([
            'posts',
            'postmeta',
            'terms',
            'term_taxonomy',
            'term_relationships',
            'termmeta',
            'wc_customer_lookup',
            'wc_order_product_lookup',
            'wc_order_stats',
        ] as $suffix) {
            $name = $this->prefix.$suffix;
            $statement = $this->wp->prepare('SHOW TABLES LIKE ?');
            $statement->execute([$name]);

            if (! $statement->fetchColumn()) {
                throw new RuntimeException("Required WooCommerce table is missing: {$name}");
            }
        }
    }

    private function sourceCounts(): array
    {
        return [
            'woocommerce_products_count' => (int) $this->fetchValue(
                "SELECT COUNT(*) FROM {$this->table('posts')} WHERE post_type = 'product' AND post_status <> 'trash'"
            ),
            'woocommerce_categories_count' => (int) $this->fetchValue(
                "SELECT COUNT(*) FROM {$this->table('term_taxonomy')} WHERE taxonomy = 'product_cat'"
            ),
            'woocommerce_images_count' => $this->sourceProductImageRelationCount(),
            'woocommerce_customers_count' => (int) $this->fetchValue("SELECT COUNT(*) FROM {$this->table('wc_customer_lookup')}"),
            'woocommerce_orders_count' => (int) $this->fetchValue(
                "SELECT COUNT(*) FROM {$this->table('posts')} WHERE post_type = 'shop_order'"
            ),
        ];
    }

    private function importCategories(): void
    {
        $rows = $this->fetchRows("
            SELECT
                t.term_id,
                t.name,
                t.slug,
                tt.term_taxonomy_id,
                tt.description,
                tt.parent,
                tt.count AS products_count
            FROM {$this->table('terms')} t
            INNER JOIN {$this->table('term_taxonomy')} tt ON tt.term_id = t.term_id
            WHERE tt.taxonomy = 'product_cat'
            ORDER BY tt.parent ASC, t.term_id ASC
        ");

        $termIds = array_map(fn (array $row): int => (int) $row['term_id'], $rows);
        $termMeta = $this->loadTermMeta($termIds, ['wpseo_title', 'wpseo_desc', '_yoast_wpseo_title', '_yoast_wpseo_metadesc']);

        foreach ($rows as $row) {
            $oldId = (int) $row['term_id'];
            $meta = $termMeta[$oldId] ?? [];

            ProductCategory::updateOrCreate(
                ['old_id' => $oldId],
                [
                    'old_term_taxonomy_id' => (int) $row['term_taxonomy_id'],
                    'parent_id' => null,
                    'name' => $this->cleanText($row['name']) ?: "Category {$oldId}",
                    'slug' => $this->uniqueSlug(ProductCategory::class, $row['slug'], 'old_id', $oldId, 'category'),
                    'old_slug' => $this->cleanText($row['slug']),
                    'description' => $this->nullableText($row['description']),
                    'meta_title' => $this->firstFilled($meta, ['wpseo_title', '_yoast_wpseo_title']),
                    'meta_description' => $this->firstFilled($meta, ['wpseo_desc', '_yoast_wpseo_metadesc']),
                    'products_count' => (int) $row['products_count'],
                    'is_active' => true,
                    'sort_order' => $oldId,
                ]
            );
        }

        $categoryIdsByOld = ProductCategory::query()->pluck('id', 'old_id')->all();

        foreach ($rows as $row) {
            $oldId = (int) $row['term_id'];
            $parentOldId = (int) $row['parent'];

            if ($parentOldId > 0 && isset($categoryIdsByOld[$parentOldId])) {
                ProductCategory::where('old_id', $oldId)->update(['parent_id' => $categoryIdsByOld[$parentOldId]]);
            }
        }

        ProductCategory::query()->each(function (ProductCategory $category): void {
            $oldSlug = $category->old_slug ?: "category-{$category->old_id}";

            $this->upsertRedirect(
                "/product-category/{$oldSlug}/",
                "/categories/{$category->slug}",
                'product_category',
                $category->id
            );
        });
    }

    private function importProducts(): void
    {
        $rows = $this->fetchRows("
            SELECT ID, post_title, post_name, post_content, post_excerpt, post_status, post_date, post_modified
            FROM {$this->table('posts')}
            WHERE post_type = 'product'
                AND post_status <> 'trash'
            ORDER BY ID ASC
        ");

        $productIds = array_map(fn (array $row): int => (int) $row['ID'], $rows);
        $meta = $this->loadPostMeta($productIds, [
            '_sku',
            '_regular_price',
            '_sale_price',
            '_price',
            '_stock',
            '_manage_stock',
            '_stock_status',
            '_thumbnail_id',
            '_product_image_gallery',
            '_yoast_wpseo_title',
            '_yoast_wpseo_metadesc',
        ]);

        $imageIdsByProduct = [];
        $allImageIds = [];

        foreach ($rows as $row) {
            $oldId = (int) $row['ID'];
            $imageIdsByProduct[$oldId] = $this->productImageIds($meta[$oldId] ?? []);
            $allImageIds = array_merge($allImageIds, $imageIdsByProduct[$oldId]);
        }

        $attachments = $this->loadAttachments(array_values(array_unique($allImageIds)));
        $categoryTermsByProduct = $this->loadObjectTermIds($productIds, 'product_cat');
        $productTypesByProduct = $this->loadObjectTermSlugs($productIds, 'product_type');
        $visibilityByProduct = $this->loadObjectTermSlugs($productIds, 'product_visibility');
        $categoryIdsByOld = ProductCategory::query()->pluck('id', 'old_id')->all();

        foreach ($rows as $row) {
            $oldId = (int) $row['ID'];
            $productMeta = $meta[$oldId] ?? [];
            $stockStatus = $this->normalizeStockStatus($productMeta['_stock_status'] ?? 'instock');
            $visibilityTerms = $visibilityByProduct[$oldId] ?? [];
            $visible = $row['post_status'] === 'publish' && ! $this->hasHiddenVisibility($visibilityTerms);
            $hasPrice = $this->money($productMeta['_price'] ?? null) !== null
                || $this->money($productMeta['_regular_price'] ?? null) !== null
                || $this->money($productMeta['_sale_price'] ?? null) !== null;
            $price = $this->money($productMeta['_price'] ?? null)
                ?? $this->money($productMeta['_sale_price'] ?? null)
                ?? $this->money($productMeta['_regular_price'] ?? null);
            $sku = $this->productSku($productMeta['_sku'] ?? null, $oldId);
            $status = $this->productStatus($row['post_status'], $stockStatus, $visible);

            if (! $hasPrice) {
                $this->logImportIssue('product', $oldId, 'Product has no WooCommerce price and was imported as not purchasable.', 'warning');
            }

            if ($sku['generated']) {
                $this->logImportIssue('product', $oldId, 'Product is missing SKU; generated fallback SKU was used.', 'warning', [
                    'generated_sku' => $sku['value'],
                ]);
            }

            $product = Product::updateOrCreate(
                ['old_id' => $oldId],
                [
                    'name' => $this->cleanText($row['post_title']) ?: "Product {$oldId}",
                    'slug' => $this->uniqueSlug(Product::class, $row['post_name'], 'old_id', $oldId, 'product'),
                    'old_slug' => $this->cleanText($row['post_name']),
                    'sku' => $sku['value'],
                    'generated_sku' => $sku['generated'],
                    'regular_price' => $this->money($productMeta['_regular_price'] ?? null),
                    'sale_price' => $this->money($productMeta['_sale_price'] ?? null),
                    'price' => $price,
                    'has_price' => $hasPrice,
                    'stock_quantity' => $this->integerOrNull($productMeta['_stock'] ?? null),
                    'manage_stock' => $this->truthyWooValue($productMeta['_manage_stock'] ?? null),
                    'stock_status' => $stockStatus,
                    'status' => $status,
                    'is_visible' => $visible,
                    'is_purchasable' => $visible && $hasPrice && $stockStatus !== 'outofstock',
                    'needs_review' => ! $hasPrice,
                    'needs_content_review' => ! $this->nullableText($row['post_content']) && ! $this->nullableText($row['post_excerpt']),
                    'is_variable' => in_array('variable', $productTypesByProduct[$oldId] ?? [], true),
                    'description' => $this->nullableText($row['post_content']),
                    'short_description' => $this->nullableText($row['post_excerpt']),
                    'meta_title' => $this->firstFilled($productMeta, ['_yoast_wpseo_title']),
                    'meta_description' => $this->firstFilled($productMeta, ['_yoast_wpseo_metadesc']),
                    'published_at' => $this->dateOrNull($row['post_date']),
                    'source_updated_at' => $this->dateOrNull($row['post_modified']),
                ]
            );

            $localCategoryIds = [];
            foreach ($categoryTermsByProduct[$oldId] ?? [] as $categoryOldId) {
                if (isset($categoryIdsByOld[$categoryOldId])) {
                    $localCategoryIds[] = $categoryIdsByOld[$categoryOldId];
                }
            }

            if ($localCategoryIds === []) {
                $this->logImportIssue('product', $oldId, 'Product has no WooCommerce product category relationship.', 'warning');
            }

            $product->categories()->sync($localCategoryIds);

            $oldSlug = $product->old_slug ?: "product-{$product->old_id}";
            $this->upsertRedirect("/product/{$oldSlug}/", "/products/{$product->slug}", 'product', $product->id);

            $this->importProductImages($product, $imageIdsByProduct[$oldId] ?? [], $attachments);
        }

        $this->importVariations($productIds);
    }

    /**
     * @param  array<int, array<string, mixed>>  $orderMeta
     */
    private function importCustomers(array $orderMeta): void
    {
        $phoneByUser = [];
        $phoneByEmail = [];

        foreach ($orderMeta as $meta) {
            $phone = $this->cleanText($meta['_billing_phone'] ?? null);
            if (! $phone) {
                continue;
            }

            $userId = (int) ($meta['_customer_user'] ?? 0);
            if ($userId > 0) {
                $phoneByUser[$userId] = $phone;
            }

            $email = strtolower((string) ($meta['_billing_email'] ?? ''));
            if ($email !== '') {
                $phoneByEmail[$email] = $phone;
            }
        }

        $rows = $this->fetchRows("
            SELECT customer_id, user_id, username, first_name, last_name, email, date_last_active,
                   date_registered, country, postcode, city, state
            FROM {$this->table('wc_customer_lookup')}
            ORDER BY customer_id ASC
        ");

        foreach ($rows as $row) {
            $oldId = (int) $row['customer_id'];
            $oldUserId = $this->integerOrNull($row['user_id']);
            $email = strtolower((string) ($row['email'] ?? ''));

            Customer::updateOrCreate(
                ['old_id' => $oldId],
                [
                    'old_user_id' => $oldUserId,
                    'username' => $this->nullableText($row['username']),
                    'first_name' => $this->nullableText($row['first_name']),
                    'last_name' => $this->nullableText($row['last_name']),
                    'email' => $email !== '' ? $email : null,
                    'phone' => ($oldUserId && isset($phoneByUser[$oldUserId])) ? $phoneByUser[$oldUserId] : ($phoneByEmail[$email] ?? null),
                    'country' => $this->nullableText($row['country']),
                    'city' => $this->nullableText($row['city']),
                    'state' => $this->nullableText($row['state']),
                    'postcode' => $this->nullableText($row['postcode']),
                    'last_active_at' => $this->dateOrNull($row['date_last_active']),
                    'registered_at' => $this->dateOrNull($row['date_registered']),
                ]
            );
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $orderMeta
     */
    private function importHistoricalOrders(array $orderMeta): void
    {
        $rows = $this->fetchRows("
            SELECT ID, post_status, post_date, post_modified
            FROM {$this->table('posts')}
            WHERE post_type = 'shop_order'
            ORDER BY ID ASC
        ");

        $orderIds = array_map(fn (array $row): int => (int) $row['ID'], $rows);
        $stats = $this->loadOrderStats($orderIds);
        $itemsByOrder = $this->loadOrderProductLookup($orderIds);
        $customersByOldId = Customer::query()->pluck('id', 'old_id')->all();
        $customersByOldUserId = Customer::query()->whereNotNull('old_user_id')->pluck('id', 'old_user_id')->all();
        $customersByEmail = Customer::query()->whereNotNull('email')->pluck('id', 'email')->all();
        $productsByOldId = Product::query()->get(['id', 'old_id', 'name', 'sku'])->keyBy('old_id');
        $fallbackProductNames = $this->loadProductTitlesFromLookup($itemsByOrder);

        foreach ($rows as $row) {
            $oldId = (int) $row['ID'];
            $meta = $orderMeta[$oldId] ?? [];
            $stat = $stats[$oldId] ?? [];
            $lookupItems = $itemsByOrder[$oldId] ?? [];
            $billingEmail = strtolower((string) ($meta['_billing_email'] ?? ''));
            $statCustomerOldId = (int) ($stat['customer_id'] ?? 0);
            $metaUserId = (int) ($meta['_customer_user'] ?? 0);
            $customerId = null;

            if ($statCustomerOldId > 0 && isset($customersByOldId[$statCustomerOldId])) {
                $customerId = $customersByOldId[$statCustomerOldId];
            } elseif ($metaUserId > 0 && isset($customersByOldUserId[$metaUserId])) {
                $customerId = $customersByOldUserId[$metaUserId];
            } elseif ($billingEmail !== '' && isset($customersByEmail[$billingEmail])) {
                $customerId = $customersByEmail[$billingEmail];
            }

            if (! $customerId && $billingEmail === '') {
                $this->logImportIssue('order', $oldId, 'Historical order has no mapped customer and no billing email.', 'warning');
            }

            $subtotal = $this->sumOrderItems($lookupItems, 'product_gross_revenue');
            $shippingFee = $this->money($stat['shipping_total'] ?? null) ?? $this->money($meta['_order_shipping'] ?? null) ?? 0.0;
            $grandTotal = $this->money($stat['total_sales'] ?? null) ?? $this->money($meta['_order_total'] ?? null) ?? 0.0;
            $discountTotal = $this->money($meta['_cart_discount'] ?? null) ?? 0.0;
            $orderNumber = $this->uniqueOrderNumber($this->cleanText($meta['_order_number'] ?? null) ?: "WC-{$oldId}", $oldId);

            $historicalOrder = HistoricalOrder::allowReadonlyWrites(fn () => HistoricalOrder::updateOrCreate(
                ['old_id' => $oldId],
                [
                    'order_number' => $orderNumber,
                    'customer_id' => $customerId,
                    'source' => 'woocommerce_import',
                    'is_historical' => true,
                    'is_readonly' => true,
                    'is_visible_to_customer' => false,
                    'is_partially_imported' => $lookupItems === [],
                    'status' => $this->normalizeOrderStatus($row['post_status']),
                    'billing_first_name' => $this->nullableText($meta['_billing_first_name'] ?? null),
                    'billing_last_name' => $this->nullableText($meta['_billing_last_name'] ?? null),
                    'billing_email' => $billingEmail !== '' ? $billingEmail : null,
                    'billing_phone' => $this->nullableText($meta['_billing_phone'] ?? null),
                    'billing_address' => $this->address($meta, 'billing'),
                    'billing_city' => $this->nullableText($meta['_billing_city'] ?? null),
                    'billing_country' => $this->nullableText($meta['_billing_country'] ?? null),
                    'shipping_first_name' => $this->nullableText($meta['_shipping_first_name'] ?? null),
                    'shipping_last_name' => $this->nullableText($meta['_shipping_last_name'] ?? null),
                    'shipping_address' => $this->address($meta, 'shipping'),
                    'shipping_city' => $this->nullableText($meta['_shipping_city'] ?? null),
                    'shipping_country' => $this->nullableText($meta['_shipping_country'] ?? null),
                    'shipping_fee' => $shippingFee,
                    'subtotal' => $subtotal,
                    'discount_total' => $discountTotal,
                    'grand_total' => $grandTotal,
                    'currency' => $this->cleanText($meta['_order_currency'] ?? null) ?: 'EGP',
                    'payment_method' => $this->nullableText($meta['_payment_method'] ?? null),
                    'payment_method_title' => $this->nullableText($meta['_payment_method_title'] ?? null),
                    'customer_note' => $this->nullableText($meta['_customer_note'] ?? null),
                    'ordered_at' => $this->dateOrNull($row['post_date']),
                    'raw_meta' => $meta,
                ]
            ));

            HistoricalOrderItem::where('historical_order_id', $historicalOrder->id)->delete();

            if ($lookupItems === []) {
                $this->logImportIssue('order', $oldId, 'No wp_wc_order_product_lookup rows were found for this historical order.', 'warning');
                continue;
            }

            foreach ($lookupItems as $lookupItem) {
                $oldProductId = (int) $lookupItem['product_id'];
                $product = $productsByOldId[$oldProductId] ?? null;

                if (! $product) {
                    $this->logImportIssue('order_item', (string) $lookupItem['order_item_id'], 'Order item product was not found in imported products.', 'warning', [
                        'order_id' => $oldId,
                        'old_product_id' => $oldProductId,
                    ]);
                }

                $quantity = max(1, (int) $lookupItem['product_qty']);
                $lineTotal = $this->money($lookupItem['product_gross_revenue'] ?? null) ?? 0.0;

                HistoricalOrderItem::create([
                    'historical_order_id' => $historicalOrder->id,
                    'product_id' => $product?->id,
                    'old_order_item_id' => (int) $lookupItem['order_item_id'],
                    'old_product_id' => $oldProductId,
                    'old_variation_id' => (int) $lookupItem['variation_id'] ?: null,
                    'product_name' => $product?->name ?: ($fallbackProductNames[$oldProductId] ?? "WooCommerce product {$oldProductId}"),
                    'sku' => $product?->sku,
                    'quantity' => $quantity,
                    'unit_price' => $quantity > 0 ? round($lineTotal / $quantity, 2) : $lineTotal,
                    'line_total' => $lineTotal,
                    'shipping_amount' => $this->money($lookupItem['shipping_amount'] ?? null) ?? 0.0,
                ]);
            }
        }
    }

    private function importVariations(array $productIds): void
    {
        if ($productIds === []) {
            return;
        }

        $rows = [];

        foreach (array_chunk($productIds, 500) as $chunk) {
            $placeholders = implode(',', array_fill(0, count($chunk), '?'));
            $rows = array_merge($rows, $this->fetchRows("
                SELECT ID, post_parent, post_content, post_status
                FROM {$this->table('posts')}
                WHERE post_type = 'product_variation'
                    AND post_status <> 'trash'
                    AND post_parent IN ({$placeholders})
                ORDER BY ID ASC
            ", $chunk));
        }

        if ($rows === []) {
            return;
        }

        $variationIds = array_map(fn (array $row): int => (int) $row['ID'], $rows);
        $meta = $this->loadPostMeta($variationIds);
        $productsByOldId = Product::query()->pluck('id', 'old_id')->all();
        $thumbnailIds = [];

        foreach ($meta as $variationMeta) {
            $thumbnailId = (int) ($variationMeta['_thumbnail_id'] ?? 0);
            if ($thumbnailId > 0) {
                $thumbnailIds[] = $thumbnailId;
            }
        }

        $attachments = $this->loadAttachments(array_values(array_unique($thumbnailIds)));

        foreach ($rows as $row) {
            $oldId = (int) $row['ID'];
            $parentOldId = (int) $row['post_parent'];
            $productId = $productsByOldId[$parentOldId] ?? null;

            if (! $productId) {
                $this->logImportIssue('variation', $oldId, 'Variation parent product was not imported.', 'warning', [
                    'parent_old_id' => $parentOldId,
                ]);

                continue;
            }

            $variationMeta = $meta[$oldId] ?? [];
            $stockStatus = $this->normalizeStockStatus($variationMeta['_stock_status'] ?? 'instock');
            $price = $this->money($variationMeta['_price'] ?? null)
                ?? $this->money($variationMeta['_sale_price'] ?? null)
                ?? $this->money($variationMeta['_regular_price'] ?? null);
            $hasPrice = $price !== null;

            ProductVariation::updateOrCreate(
                ['old_id' => $oldId],
                [
                    'product_id' => $productId,
                    'sku' => $this->variationSku($variationMeta['_sku'] ?? null, $oldId),
                    'regular_price' => $this->money($variationMeta['_regular_price'] ?? null),
                    'sale_price' => $this->money($variationMeta['_sale_price'] ?? null),
                    'price' => $price,
                    'has_price' => $hasPrice,
                    'stock_quantity' => $this->integerOrNull($variationMeta['_stock'] ?? null),
                    'manage_stock' => $this->truthyWooValue($variationMeta['_manage_stock'] ?? null),
                    'stock_status' => $stockStatus,
                    'is_purchasable' => $hasPrice && $stockStatus !== 'outofstock',
                    'description' => $this->nullableText($row['post_content']),
                    'attributes' => $this->variationAttributes($variationMeta),
                ]
            );

            Product::whereKey($productId)->update(['is_variable' => true]);

            $thumbnailId = (int) ($variationMeta['_thumbnail_id'] ?? 0);
            if ($thumbnailId > 0) {
                $product = Product::find($productId);
                if ($product) {
                    $this->importProductImages($product, [$thumbnailId], $attachments, 1000);
                }
            }
        }
    }

    /**
     * @param  array<int, int>  $imageIds
     * @param  array<int, array<string, mixed>>  $attachments
     */
    private function importProductImages(Product $product, array $imageIds, array $attachments, int $sortOffset = 0): void
    {
        $imageIds = array_values(array_unique(array_filter(array_map('intval', $imageIds))));

        foreach ($imageIds as $index => $attachmentId) {
            $attachment = $attachments[$attachmentId] ?? null;

            if (! $attachment) {
                $this->logImportIssue('image', $attachmentId, 'Image attachment post or _wp_attached_file meta was not found.', 'warning', [
                    'product_old_id' => $product->old_id,
                ]);

                continue;
            }

            $copied = $this->copyProductImage($attachment, $product);

            if (! $copied) {
                continue;
            }

            ProductImage::updateOrCreate(
                [
                    'product_id' => $product->id,
                    'old_attachment_id' => $attachmentId,
                ],
                [
                    'source_path' => $copied['source_path'],
                    'path' => $copied['path'],
                    'thumbnail_path' => $copied['thumbnail_path'],
                    'webp_path' => $copied['webp_path'],
                    'alt' => $this->nullableText($attachment['alt'] ?? null) ?: $this->nullableText($attachment['title'] ?? null),
                    'is_primary' => $index === 0 && $sortOffset === 0,
                    'sort_order' => $sortOffset + $index,
                ]
            );
        }
    }

    /**
     * @param  array<string, mixed>  $attachment
     * @return null|array{source_path: string, path: string, thumbnail_path: null|string, webp_path: null|string}
     */
    private function copyProductImage(array $attachment, Product $product): ?array
    {
        $relativeSource = trim((string) ($attachment['attached_file'] ?? ''), "\\/");

        if ($relativeSource === '') {
            $this->logImportIssue('image', (string) $attachment['ID'], 'Attachment is missing _wp_attached_file metadata.', 'warning', [
                'product_old_id' => $product->old_id,
            ]);

            return null;
        }

        $sourcePath = $this->uploadsPath.DIRECTORY_SEPARATOR.str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $relativeSource);

        if (! is_file($sourcePath)) {
            $this->logImportIssue('image', (string) $attachment['ID'], 'Image file does not exist under wp-content/uploads.', 'error', [
                'product_old_id' => $product->old_id,
                'source_path' => $sourcePath,
            ]);

            return null;
        }

        $extension = strtolower(pathinfo($sourcePath, PATHINFO_EXTENSION)) ?: 'jpg';
        $fileName = $this->safeFileName((int) $attachment['ID'], $sourcePath);
        $destinationDir = public_path('imported/products');
        $thumbnailDir = public_path('imported/products/thumbnails');
        $webpDir = public_path('imported/products/webp');

        File::ensureDirectoryExists($destinationDir);
        File::ensureDirectoryExists($thumbnailDir);
        File::ensureDirectoryExists($webpDir);

        $destination = $destinationDir.DIRECTORY_SEPARATOR.$fileName;
        $relativeDestination = 'imported/products/'.$fileName;

        if (! is_file($destination) && ! copy($sourcePath, $destination)) {
            $this->logImportIssue('image', (string) $attachment['ID'], 'Image file could not be copied into Laravel public directory.', 'error', [
                'product_old_id' => $product->old_id,
                'source_path' => $sourcePath,
                'destination' => $destination,
            ]);

            return null;
        }

        $thumbnailName = pathinfo($fileName, PATHINFO_FILENAME).'-thumb.jpg';
        $webpName = pathinfo($fileName, PATHINFO_FILENAME).'.webp';
        $thumbnailPath = $thumbnailDir.DIRECTORY_SEPARATOR.$thumbnailName;
        $webpPath = $webpDir.DIRECTORY_SEPARATOR.$webpName;
        $relativeThumbnail = 'imported/products/thumbnails/'.$thumbnailName;
        $relativeWebp = 'imported/products/webp/'.$webpName;

        if (! $this->createDerivativeImage($sourcePath, $thumbnailPath, 'jpg', 480)) {
            $relativeThumbnail = null;
        }

        if (! $this->createDerivativeImage($sourcePath, $webpPath, 'webp', 1200)) {
            $relativeWebp = null;
        }

        return [
            'source_path' => $sourcePath,
            'path' => $relativeDestination,
            'thumbnail_path' => $relativeThumbnail,
            'webp_path' => $relativeWebp,
        ];
    }

    private function createDerivativeImage(string $sourcePath, string $destinationPath, string $format, int $maxWidth): bool
    {
        if (is_file($destinationPath)) {
            return true;
        }

        if (! function_exists('getimagesize')) {
            return false;
        }

        $size = @getimagesize($sourcePath);
        if (! $size) {
            return false;
        }

        [$width, $height, $type] = $size;
        if ($width <= 0 || $height <= 0) {
            return false;
        }

        $source = match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($sourcePath),
            IMAGETYPE_PNG => @imagecreatefrompng($sourcePath),
            IMAGETYPE_GIF => @imagecreatefromgif($sourcePath),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($sourcePath) : false,
            default => false,
        };

        if (! $source) {
            return false;
        }

        $targetWidth = min($width, $maxWidth);
        $targetHeight = (int) round($height * ($targetWidth / $width));
        $target = imagecreatetruecolor($targetWidth, $targetHeight);

        imagecopyresampled($target, $source, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);

        $created = match ($format) {
            'webp' => function_exists('imagewebp') ? imagewebp($target, $destinationPath, 82) : false,
            default => imagejpeg($target, $destinationPath, 82),
        };

        imagedestroy($source);
        imagedestroy($target);

        return (bool) $created;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function loadOrderMeta(): array
    {
        $orderIds = $this->fetchColumn("
            SELECT ID
            FROM {$this->table('posts')}
            WHERE post_type = 'shop_order'
            ORDER BY ID ASC
        ");

        return $this->loadPostMeta(array_map('intval', $orderIds));
    }

    /**
     * @param  array<int, int>  $orderIds
     * @return array<int, array<string, mixed>>
     */
    private function loadOrderStats(array $orderIds): array
    {
        $stats = [];

        foreach (array_chunk($orderIds, 500) as $chunk) {
            $placeholders = implode(',', array_fill(0, count($chunk), '?'));
            foreach ($this->fetchRows("SELECT * FROM {$this->table('wc_order_stats')} WHERE order_id IN ({$placeholders})", $chunk) as $row) {
                $stats[(int) $row['order_id']] = $row;
            }
        }

        return $stats;
    }

    /**
     * @param  array<int, int>  $orderIds
     * @return array<int, array<int, array<string, mixed>>>
     */
    private function loadOrderProductLookup(array $orderIds): array
    {
        $items = [];

        foreach (array_chunk($orderIds, 500) as $chunk) {
            $placeholders = implode(',', array_fill(0, count($chunk), '?'));
            foreach ($this->fetchRows("SELECT * FROM {$this->table('wc_order_product_lookup')} WHERE order_id IN ({$placeholders}) ORDER BY order_id ASC, order_item_id ASC", $chunk) as $row) {
                $items[(int) $row['order_id']][] = $row;
            }
        }

        return $items;
    }

    /**
     * @param  array<int, array<int, array<string, mixed>>>  $itemsByOrder
     * @return array<int, string>
     */
    private function loadProductTitlesFromLookup(array $itemsByOrder): array
    {
        $productIds = [];

        foreach ($itemsByOrder as $items) {
            foreach ($items as $item) {
                $oldProductId = (int) $item['product_id'];
                if ($oldProductId > 0) {
                    $productIds[] = $oldProductId;
                }
            }
        }

        $productIds = array_values(array_unique($productIds));
        $titles = [];

        foreach (array_chunk($productIds, 500) as $chunk) {
            $placeholders = implode(',', array_fill(0, count($chunk), '?'));
            foreach ($this->fetchRows("SELECT ID, post_title FROM {$this->table('posts')} WHERE ID IN ({$placeholders})", $chunk) as $row) {
                $titles[(int) $row['ID']] = $this->cleanText($row['post_title']) ?: "WooCommerce product {$row['ID']}";
            }
        }

        return $titles;
    }

    private function finishBatch(string $status): void
    {
        if (! $this->batch) {
            return;
        }

        $this->batch->update([
            'status' => $status,
            'laravel_products_count' => Product::count(),
            'laravel_categories_count' => ProductCategory::count(),
            'laravel_images_count' => ProductImage::count(),
            'laravel_customers_count' => Customer::count(),
            'laravel_orders_count' => HistoricalOrder::count(),
            'error_count' => ImportError::where('import_batch_id', $this->batch->id)->count(),
            'finished_at' => now(),
        ]);
    }

    private function writeArtifacts(): void
    {
        if (! $this->batch) {
            return;
        }

        $this->writeErrorsCsv();
        $this->writeComparisonReport();
    }

    private function writeErrorsCsv(): void
    {
        if (! $this->batch) {
            return;
        }

        $path = base_path("IMPORT_ERRORS_BATCH_{$this->batch->id}.csv");
        $handle = fopen($path, 'wb');

        if (! $handle) {
            return;
        }

        fputcsv($handle, ['id', 'severity', 'entity_type', 'source_id', 'message', 'payload', 'created_at']);

        ImportError::where('import_batch_id', $this->batch->id)
            ->orderBy('id')
            ->chunk(500, function ($errors) use ($handle): void {
                foreach ($errors as $error) {
                    fputcsv($handle, [
                        $error->id,
                        $error->severity,
                        $error->entity_type,
                        $error->source_id,
                        $error->message,
                        json_encode($error->payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                        $error->created_at?->toDateTimeString(),
                    ]);
                }
            });

        fclose($handle);
    }

    private function writeComparisonReport(): void
    {
        if (! $this->batch) {
            return;
        }

        $batch = $this->batch->refresh();
        $errorCsv = "IMPORT_ERRORS_BATCH_{$batch->id}.csv";
        $errorRows = ImportError::where('import_batch_id', $batch->id)
            ->orderByRaw("CASE severity WHEN 'error' THEN 0 ELSE 1 END")
            ->orderBy('id')
            ->limit(100)
            ->get();

        $lines = [
            '# WooCommerce Import Comparison Report',
            '',
            '- Generated at: '.now()->toDateTimeString(),
            '- Import batch ID: '.$batch->id,
            '- Status: '.$batch->status,
            '- Started at: '.$batch->started_at?->toDateTimeString(),
            '- Finished at: '.$batch->finished_at?->toDateTimeString(),
            '- Source database: '.(config('woocommerce.source.database') ?: 'unknown'),
            '- WordPress uploads copied from: '.$this->uploadsPath,
            '',
            '## Count Comparison',
            '',
            '| Entity | WooCommerce source | Laravel imported |',
            '| --- | ---: | ---: |',
            '| Products | '.$batch->woocommerce_products_count.' | '.$batch->laravel_products_count.' |',
            '| Product categories | '.$batch->woocommerce_categories_count.' | '.$batch->laravel_categories_count.' |',
            '| Product image relations | '.$batch->woocommerce_images_count.' | '.$batch->laravel_images_count.' |',
            '| Customers | '.$batch->woocommerce_customers_count.' | '.$batch->laravel_customers_count.' |',
            '| Historical orders | '.$batch->woocommerce_orders_count.' | '.$batch->laravel_orders_count.' |',
            '| Import error records | '.$batch->error_count.' | '.$batch->error_count.' |',
            '',
            '## Error Log',
            '',
            'Full CSV: `'.$errorCsv.'`',
            '',
        ];

        if ($errorRows->isEmpty()) {
            $lines[] = 'No import_errors records were created for this batch.';
        } else {
            $lines[] = '| Severity | Entity | Source ID | Message |';
            $lines[] = '| --- | --- | --- | --- |';

            foreach ($errorRows as $error) {
                $lines[] = '| '.$this->markdownCell($error->severity)
                    .' | '.$this->markdownCell($error->entity_type)
                    .' | '.$this->markdownCell((string) $error->source_id)
                    .' | '.$this->markdownCell($error->message).' |';
            }

            if ($batch->error_count > $errorRows->count()) {
                $lines[] = '';
                $lines[] = 'Only the first '.$errorRows->count().' error records are shown here. See the CSV and `import_errors` table for the complete list.';
            }
        }

        $lines[] = '';
        $lines[] = '## Notes';
        $lines[] = '';
        $lines[] = '- WordPress was used as a read-only source.';
        $lines[] = '- Product images were copied from `wp-content/uploads`; original files were not deleted or modified.';
        $lines[] = '- Historical orders are imported with `is_historical = true` and `is_readonly = true`.';

        File::put(base_path('IMPORT_COMPARISON_REPORT.md'), implode(PHP_EOL, $lines).PHP_EOL);
    }

    private function logImportIssue(string $entityType, int|string|null $sourceId, string $message, string $severity = 'warning', array $payload = []): void
    {
        ImportError::create([
            'import_batch_id' => $this->batch?->id,
            'entity_type' => $entityType,
            'source_id' => $sourceId !== null ? (string) $sourceId : null,
            'severity' => $severity,
            'message' => $message,
            'payload' => $payload ?: null,
        ]);
    }

    /**
     * @param  array<int, int>  $postIds
     * @param  null|array<int, string>  $keys
     * @return array<int, array<string, mixed>>
     */
    private function loadPostMeta(array $postIds, ?array $keys = null): array
    {
        $result = [];
        $postIds = array_values(array_unique(array_filter(array_map('intval', $postIds))));

        foreach (array_chunk($postIds, 500) as $chunk) {
            $postPlaceholders = implode(',', array_fill(0, count($chunk), '?'));
            $params = $chunk;
            $keySql = '';

            if ($keys !== null && $keys !== []) {
                $keySql = ' AND meta_key IN ('.implode(',', array_fill(0, count($keys), '?')).')';
                $params = array_merge($params, $keys);
            }

            foreach ($this->fetchRows("SELECT post_id, meta_key, meta_value FROM {$this->table('postmeta')} WHERE post_id IN ({$postPlaceholders}){$keySql}", $params) as $row) {
                $result[(int) $row['post_id']][(string) $row['meta_key']] = $row['meta_value'];
            }
        }

        return $result;
    }

    /**
     * @param  array<int, int>  $termIds
     * @param  array<int, string>  $keys
     * @return array<int, array<string, mixed>>
     */
    private function loadTermMeta(array $termIds, array $keys): array
    {
        $result = [];
        $termIds = array_values(array_unique(array_filter(array_map('intval', $termIds))));

        foreach (array_chunk($termIds, 500) as $chunk) {
            $termPlaceholders = implode(',', array_fill(0, count($chunk), '?'));
            $params = array_merge($chunk, $keys);
            $keyPlaceholders = implode(',', array_fill(0, count($keys), '?'));

            foreach ($this->fetchRows("SELECT term_id, meta_key, meta_value FROM {$this->table('termmeta')} WHERE term_id IN ({$termPlaceholders}) AND meta_key IN ({$keyPlaceholders})", $params) as $row) {
                $result[(int) $row['term_id']][(string) $row['meta_key']] = $row['meta_value'];
            }
        }

        return $result;
    }

    /**
     * @param  array<int, int>  $attachmentIds
     * @return array<int, array<string, mixed>>
     */
    private function loadAttachments(array $attachmentIds): array
    {
        $attachmentIds = array_values(array_unique(array_filter(array_map('intval', $attachmentIds))));

        if ($attachmentIds === []) {
            return [];
        }

        $attachments = [];

        foreach (array_chunk($attachmentIds, 500) as $chunk) {
            $placeholders = implode(',', array_fill(0, count($chunk), '?'));
            foreach ($this->fetchRows("SELECT ID, post_title, guid FROM {$this->table('posts')} WHERE ID IN ({$placeholders}) AND post_type = 'attachment'", $chunk) as $row) {
                $attachments[(int) $row['ID']] = [
                    'ID' => (int) $row['ID'],
                    'title' => $row['post_title'],
                    'guid' => $row['guid'],
                ];
            }
        }

        $meta = $this->loadPostMeta($attachmentIds, ['_wp_attached_file', '_wp_attachment_image_alt']);

        foreach ($attachments as $id => $attachment) {
            $attachmentMeta = $meta[$id] ?? [];
            $attachment['attached_file'] = $attachmentMeta['_wp_attached_file'] ?? null;
            $attachment['alt'] = $attachmentMeta['_wp_attachment_image_alt'] ?? null;
            $attachments[$id] = $attachment;
        }

        return array_filter($attachments, fn (array $attachment): bool => ! empty($attachment['attached_file']));
    }

    /**
     * @param  array<int, int>  $objectIds
     * @return array<int, array<int, int>>
     */
    private function loadObjectTermIds(array $objectIds, string $taxonomy): array
    {
        $terms = [];
        $objectIds = array_values(array_unique(array_filter(array_map('intval', $objectIds))));

        foreach (array_chunk($objectIds, 500) as $chunk) {
            $placeholders = implode(',', array_fill(0, count($chunk), '?'));
            $params = array_merge([$taxonomy], $chunk);

            foreach ($this->fetchRows("
                SELECT tr.object_id, t.term_id
                FROM {$this->table('term_relationships')} tr
                INNER JOIN {$this->table('term_taxonomy')} tt ON tt.term_taxonomy_id = tr.term_taxonomy_id
                INNER JOIN {$this->table('terms')} t ON t.term_id = tt.term_id
                WHERE tt.taxonomy = ?
                    AND tr.object_id IN ({$placeholders})
            ", $params) as $row) {
                $terms[(int) $row['object_id']][] = (int) $row['term_id'];
            }
        }

        return $terms;
    }

    /**
     * @param  array<int, int>  $objectIds
     * @return array<int, array<int, string>>
     */
    private function loadObjectTermSlugs(array $objectIds, string $taxonomy): array
    {
        $terms = [];
        $objectIds = array_values(array_unique(array_filter(array_map('intval', $objectIds))));

        foreach (array_chunk($objectIds, 500) as $chunk) {
            $placeholders = implode(',', array_fill(0, count($chunk), '?'));
            $params = array_merge([$taxonomy], $chunk);

            foreach ($this->fetchRows("
                SELECT tr.object_id, t.slug
                FROM {$this->table('term_relationships')} tr
                INNER JOIN {$this->table('term_taxonomy')} tt ON tt.term_taxonomy_id = tr.term_taxonomy_id
                INNER JOIN {$this->table('terms')} t ON t.term_id = tt.term_id
                WHERE tt.taxonomy = ?
                    AND tr.object_id IN ({$placeholders})
            ", $params) as $row) {
                $terms[(int) $row['object_id']][] = (string) $row['slug'];
            }
        }

        return $terms;
    }

    /**
     * @param  array<string, mixed>  $meta
     * @return array<int, int>
     */
    private function productImageIds(array $meta): array
    {
        $ids = [];
        $featured = (int) ($meta['_thumbnail_id'] ?? 0);

        if ($featured > 0) {
            $ids[] = $featured;
        }

        foreach (explode(',', (string) ($meta['_product_image_gallery'] ?? '')) as $id) {
            $id = (int) trim($id);
            if ($id > 0) {
                $ids[] = $id;
            }
        }

        return array_values(array_unique($ids));
    }

    private function sourceProductImageRelationCount(): int
    {
        $productIds = $this->fetchColumn("
            SELECT ID
            FROM {$this->table('posts')}
            WHERE post_type = 'product'
                AND post_status <> 'trash'
        ");
        $meta = $this->loadPostMeta(array_map('intval', $productIds), ['_thumbnail_id', '_product_image_gallery']);
        $count = 0;

        foreach ($meta as $productMeta) {
            $count += count($this->productImageIds($productMeta));
        }

        return $count;
    }

    /**
     * @param  array<string, mixed>  $meta
     * @return array<string, string>
     */
    private function variationAttributes(array $meta): array
    {
        $attributes = [];

        foreach ($meta as $key => $value) {
            if (str_starts_with((string) $key, 'attribute_')) {
                $attributes[(string) $key] = (string) $value;
            }
        }

        return $attributes;
    }

    private function sumOrderItems(array $lookupItems, string $column): float
    {
        $total = 0.0;

        foreach ($lookupItems as $item) {
            $total += $this->money($item[$column] ?? null) ?? 0.0;
        }

        return round($total, 2);
    }

    /**
     * @param  array<string, mixed>  $meta
     */
    private function address(array $meta, string $prefix): ?string
    {
        $parts = array_filter([
            $this->nullableText($meta["_{$prefix}_address_1"] ?? null),
            $this->nullableText($meta["_{$prefix}_address_2"] ?? null),
        ]);

        return $parts ? implode(PHP_EOL, $parts) : null;
    }

    private function productSku(mixed $rawSku, int $oldId): array
    {
        $sku = $this->cleanText($rawSku);
        $generated = false;

        if (! $sku) {
            $sku = "AF-{$oldId}";
            $generated = true;
        }

        $existing = Product::where('sku', $sku)->where('old_id', '<>', $oldId)->first();

        if ($existing) {
            $this->logImportIssue('product', $oldId, 'Duplicate product SKU detected; old ID suffix was appended.', 'warning', [
                'original_sku' => $sku,
                'existing_old_id' => $existing->old_id,
            ]);

            $sku = "{$sku}-{$oldId}";
        }

        return ['value' => $sku, 'generated' => $generated];
    }

    private function variationSku(mixed $rawSku, int $oldId): ?string
    {
        $sku = $this->cleanText($rawSku);

        if (! $sku) {
            return null;
        }

        $existing = ProductVariation::where('sku', $sku)->where('old_id', '<>', $oldId)->first();

        if ($existing) {
            $this->logImportIssue('variation', $oldId, 'Duplicate variation SKU detected; old ID suffix was appended.', 'warning', [
                'original_sku' => $sku,
                'existing_old_id' => $existing->old_id,
            ]);

            return "{$sku}-{$oldId}";
        }

        return $sku;
    }

    private function uniqueOrderNumber(string $orderNumber, int $oldId): string
    {
        $existing = HistoricalOrder::where('order_number', $orderNumber)->where('old_id', '<>', $oldId)->first();

        if ($existing) {
            $this->logImportIssue('order', $oldId, 'Duplicate WooCommerce order number detected; old ID suffix was appended.', 'warning', [
                'original_order_number' => $orderNumber,
                'existing_old_id' => $existing->old_id,
            ]);

            return "{$orderNumber}-{$oldId}";
        }

        return $orderNumber;
    }

    private function productStatus(string $postStatus, string $stockStatus, bool $visible): string
    {
        if ($postStatus !== 'publish' || ! $visible) {
            return 'hidden';
        }

        if ($stockStatus === 'outofstock') {
            return 'unavailable';
        }

        return 'published';
    }

    private function hasHiddenVisibility(array $visibilityTerms): bool
    {
        return (bool) array_intersect($visibilityTerms, ['exclude-from-catalog', 'exclude-from-search']);
    }

    private function normalizeStockStatus(mixed $value): string
    {
        $value = strtolower(trim((string) $value));

        return match ($value) {
            'instock', 'outofstock', 'onbackorder' => $value,
            default => 'instock',
        };
    }

    private function normalizeOrderStatus(string $status): string
    {
        return Str::of($status)->replaceStart('wc-', '')->toString();
    }

    private function truthyWooValue(mixed $value): bool
    {
        return in_array(strtolower(trim((string) $value)), ['1', 'true', 'yes', 'on'], true);
    }

    private function integerOrNull(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        return is_numeric($value) ? (int) $value : null;
    }

    private function money(mixed $value): ?float
    {
        if ($value === null) {
            return null;
        }

        $value = trim(str_replace(',', '', (string) $value));

        if ($value === '' || ! is_numeric($value)) {
            return null;
        }

        return round((float) $value, 2);
    }

    private function dateOrNull(mixed $value): ?Carbon
    {
        $value = trim((string) $value);

        if ($value === '' || str_starts_with($value, '0000-00-00')) {
            return null;
        }

        try {
            return Carbon::parse($value);
        } catch (Throwable) {
            return null;
        }
    }

    private function nullableText(mixed $value): ?string
    {
        $value = $this->cleanText($value);

        return $value !== '' ? $value : null;
    }

    private function cleanText(mixed $value): string
    {
        return trim((string) ($value ?? ''));
    }

    /**
     * @param  array<string, mixed>  $values
     * @param  array<int, string>  $keys
     */
    private function firstFilled(array $values, array $keys): ?string
    {
        foreach ($keys as $key) {
            $value = $this->nullableText($values[$key] ?? null);

            if ($value !== null) {
                return $value;
            }
        }

        return null;
    }

    private function uniqueSlug(string $modelClass, mixed $candidate, string $oldColumn, int $oldId, string $prefix): string
    {
        $base = $this->cleanSlug((string) $candidate) ?: "{$prefix}-{$oldId}";
        $slug = $base;
        $suffix = 2;

        while ($modelClass::query()->where('slug', $slug)->where($oldColumn, '<>', $oldId)->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }

    private function cleanSlug(string $value): ?string
    {
        $value = trim($value, " \t\n\r\0\x0B/");

        if ($value === '') {
            return null;
        }

        if (preg_match('/^[A-Za-z0-9-]+$/', $value)) {
            return strtolower($value);
        }

        $decoded = rawurldecode($value);
        $slug = Str::slug($decoded);

        return $slug !== '' ? $slug : null;
    }

    private function upsertRedirect(string $oldPath, string $newPath, string $entityType, int $entityId): void
    {
        Redirect::updateOrCreate(
            ['old_path' => $oldPath],
            [
                'new_path' => $newPath,
                'status_code' => 301,
                'entity_type' => $entityType,
                'entity_id' => $entityId,
                'is_active' => true,
            ]
        );
    }

    private function safeFileName(int $attachmentId, string $sourcePath): string
    {
        $extension = strtolower(pathinfo($sourcePath, PATHINFO_EXTENSION)) ?: 'jpg';
        $base = pathinfo($sourcePath, PATHINFO_FILENAME);
        $base = preg_replace('/[^A-Za-z0-9._-]+/', '-', $base) ?: 'image';
        $base = trim($base, '-_.') ?: 'image';

        return "{$attachmentId}-{$base}.{$extension}";
    }

    private function table(string $suffix): string
    {
        return '`'.str_replace('`', '', $this->prefix.$suffix).'`';
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function fetchRows(string $sql, array $params = []): array
    {
        $statement = $this->wp->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll();
    }

    /**
     * @return array<int, mixed>
     */
    private function fetchColumn(string $sql, array $params = []): array
    {
        $statement = $this->wp->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll(PDO::FETCH_COLUMN);
    }

    private function fetchValue(string $sql, array $params = []): mixed
    {
        $statement = $this->wp->prepare($sql);
        $statement->execute($params);

        return $statement->fetchColumn();
    }

    private function tell(string $message): void
    {
        if ($this->progress) {
            ($this->progress)($message);
        }
    }

    private function markdownCell(?string $value): string
    {
        $value = (string) $value;
        $value = str_replace(["\r", "\n", '|'], [' ', ' ', '\|'], $value);

        return trim($value);
    }
}
