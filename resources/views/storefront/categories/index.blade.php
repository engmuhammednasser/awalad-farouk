@extends('storefront.layout')

@section('title', 'التصنيفات')

@section('content')
    <section class="section">
        <div class="wrap">
            <div class="breadcrumbs">
                <a href="{{ url('/') }}">الرئيسية</a>
                <span class="sep">/</span>
                <span style="color: var(--ink);">التصنيفات</span>
            </div>

            <div class="section-header">
                <div>
                    <h1 class="section-title">جميع التصنيفات</h1>
                    <p class="section-subtitle">تصفح منتجاتنا حسب التصنيف</p>
                </div>
            </div>

            @if ($categories->isEmpty())
                <div class="empty-state">
                    <div class="empty-state-icon">📂</div>
                    <h2>لا توجد تصنيفات</h2>
                    <p>عذراً، لا تتوفر أي تصنيفات حالياً.</p>
                </div>
            @else
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 24px;">
                    @foreach ($categories as $category)
                        <div style="background: var(--bg-card); border: 1px solid var(--line); border-radius: var(--radius); padding: 24px;">
                            <h2 style="font-size: 20px; font-weight: 700; margin-bottom: 8px;">
                                <a href="{{ url('/category/' . $category->slug) }}" style="display: flex; align-items: center; justify-content: space-between;">
                                    {{ $category->name }}
                                    <span style="font-size: 14px; color: var(--brand-light);">{{ $category->products_count }} منتج</span>
                                </a>
                            </h2>
                            @if ($category->description)
                                <p style="color: var(--ink-secondary); font-size: 14px; margin-bottom: 16px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    {{ strip_tags($category->description) }}
                                </p>
                            @endif

                            @if ($category->children->isNotEmpty())
                                <ul style="list-style: none; display: grid; gap: 8px; border-top: 1px solid var(--line); padding-top: 16px; margin-top: 16px;">
                                    @foreach ($category->children as $child)
                                        <li>
                                            <a href="{{ url('/category/' . $child->slug) }}" style="color: var(--ink-secondary); font-size: 14px; display: flex; align-items: center; gap: 6px;">
                                                <span style="color: var(--brand); font-size: 18px;">•</span> {{ $child->name }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
