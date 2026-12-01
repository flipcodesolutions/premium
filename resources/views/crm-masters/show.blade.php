@extends('layouts.app')

@php
    $defaultKeywords = strtolower($record->title ?? 'building inspection') . ', building inspection Melbourne, pest inspection Melbourne, Premium Building & Pest Inspections';
    $metaKeywords = !empty($record->meta_keywords) ? $record->meta_keywords : $defaultKeywords;
    $authorName = (!empty($record->author) && !str_contains($record->author, '@')) ? $record->author : 'Premium Building & Pest Inspections';
    $pageTitle = !empty($record->meta_title) ? $record->meta_title : (($record->title ?? 'Information') . ' | Premium Building & Pest Inspections');
    $metaDescription = !empty($record->meta_description)
        ? $record->meta_description
        : Str::limit(strip_tags($record->description ?? ''), 155);
    $imageUrl = $record->image_url;
    $ogImageUrl = $record->og_image_url ?: $imageUrl;
@endphp

@section('title', $pageTitle)
@section('meta_description', $metaDescription)
@section('meta_keywords', $metaKeywords)
@section('meta_author', $authorName)

@if(!empty($record->meta_title))
@section('og_title', $record->meta_title)
@endif
@if(!empty($metaDescription))
@section('og_description', $metaDescription)
@endif
@if(!empty($ogImageUrl))
@section('og_image', $ogImageUrl)
@endif

@section('content')

{{-- =========================================================
     HERO BANNER
========================================================= --}}
<section class="crm-hero-section">
    <div class="container">
        <div class="crm-hero-content" data-aos="fade-up" data-aos-duration="700">
            <span class="crm-hero-badge">
                <i class="bi bi-shield-check me-1"></i> PREMIUM BUILDING &amp; PEST INSPECTIONS
            </span>

            <h1 class="crm-hero-title">{{ $record->title }}</h1>

            <div class="crm-hero-meta">
                @if($record->publish_date)
                    <span><i class="bi bi-calendar3 me-1"></i> {{ $record->publish_date->format('F j, Y') }}</span>
                    <span class="mx-2">&bull;</span>
                @endif
                <span><i class="bi bi-person-check me-1"></i> {{ $authorName }}</span>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================
     MAIN CONTENT + SIDEBAR
========================================================= --}}
<section class="crm-content-section py-5">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <!-- Main Content -->
            <div class="col-lg-8">
                <article class="crm-article-card">
                    @if(!empty($imageUrl))
                        <div class="crm-featured-image-wrap mb-4">
                            <img src="{{ $imageUrl }}"
                                 alt="{{ $record->title }}"
                                 title="{{ $record->title }}"
                                 class="crm-featured-image">
                        </div>
                    @endif

                    <div class="crm-rich-content">
                        {!! $record->description !!}
                    </div>
                </article>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <aside class="crm-sidebar-sticky">
                    <!-- Quick Action Card -->
                    <div class="crm-cta-card mb-4">
                        <div class="crm-cta-icon">
                            <i class="bi bi-telephone-fill"></i>
                        </div>
                        <h4>Need an Expert Inspection?</h4>
                        <p>Book a certified building &amp; pest inspection across Melbourne with same-day 24-hour reporting.</p>
                        <div class="d-grid gap-2">
                            <a href="{{ route('booking.create') }}" class="btn btn-crm-green">
                                <i class="bi bi-calendar-check me-2"></i> Book Inspection Now
                            </a>
                            <a href="tel:0466001551" class="btn btn-crm-outline">
                                <i class="bi bi-telephone me-2"></i> Call 0466 001 551
                            </a>
                        </div>
                    </div>

                    @if(isset($otherRecords) && $otherRecords->count() > 0)
                        <div class="crm-links-card">
                            <h5 class="crm-links-heading">Related Resources</h5>
                            <ul class="crm-links-list">
                                @foreach($otherRecords as $other)
                                    <li>
                                        <a href="{{ route('crm.show', $other->slug) }}">
                                            <i class="bi bi-chevron-right me-2 text-success"></i>
                                            <span>{{ $other->title }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </aside>
            </div>
        </div>
    </div>
</section>

@push('styles')
<style>
    .crm-hero-section {
        background: linear-gradient(135deg, #05213F 0%, #0B3563 100%);
        padding: 70px 0 60px;
        color: #ffffff;
    }

    .crm-hero-badge {
        display: inline-block;
        color: #48A900;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1.4px;
        text-transform: uppercase;
        margin-bottom: 12px;
    }

    .crm-hero-title {
        font-size: clamp(1.75rem, 3.2vw, 2.65rem);
        font-weight: 800;
        color: #ffffff;
        line-height: 1.25;
        margin-bottom: 14px;
    }

    .crm-hero-meta {
        font-size: 13.5px;
        color: #cbd5e1;
    }

    .crm-content-section {
        background-color: #f8fafc;
    }

    .crm-article-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 32px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
    }

    .crm-featured-image-wrap {
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }

    .crm-featured-image {
        width: 100%;
        max-height: 440px;
        object-fit: cover;
        display: block;
    }

    .crm-rich-content {
        color: #334155;
        font-size: 15.5px;
        line-height: 1.8;
    }

    .crm-rich-content h2,
    .crm-rich-content h3,
    .crm-rich-content h4 {
        color: #05213F;
        font-weight: 700;
        margin-top: 1.5rem;
        margin-bottom: 0.75rem;
    }

    .crm-rich-content p {
        margin-bottom: 1rem;
    }

    .crm-rich-content ul,
    .crm-rich-content ol {
        padding-left: 1.35rem;
        margin-bottom: 1.1rem;
    }

    .crm-sidebar-sticky {
        position: sticky;
        top: 100px;
    }

    .crm-cta-card {
        background: linear-gradient(135deg, #05213F, #103A68);
        color: #ffffff;
        border-radius: 12px;
        padding: 28px 24px;
        text-align: center;
        box-shadow: 0 10px 28px rgba(5, 33, 63, 0.16);
    }

    .crm-cta-icon {
        width: 54px;
        height: 54px;
        border-radius: 50%;
        background: rgba(72, 169, 0, 0.2);
        color: #48A900;
        font-size: 1.5rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 14px;
    }

    .crm-cta-card h4 {
        color: #ffffff;
        font-size: 1.15rem;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .crm-cta-card p {
        color: #cbd5e1;
        font-size: 0.88rem;
        line-height: 1.55;
        margin-bottom: 18px;
    }

    .btn-crm-green {
        background-color: #48A900;
        color: #ffffff !important;
        font-weight: 700;
        border-radius: 6px;
        padding: 10px 16px;
        border: none;
    }

    .btn-crm-green:hover {
        background-color: #3d9100;
    }

    .btn-crm-outline {
        background: transparent;
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.35);
        font-weight: 600;
        border-radius: 6px;
        padding: 10px 16px;
    }

    .btn-crm-outline:hover {
        background: rgba(255, 255, 255, 0.1);
    }

    .crm-links-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 22px;
    }

    .crm-links-heading {
        color: #05213F;
        font-size: 1rem;
        font-weight: 700;
        margin-bottom: 14px;
        padding-bottom: 10px;
        border-bottom: 1px solid #e2e8f0;
    }

    .crm-links-list {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .crm-links-list li + li {
        margin-top: 10px;
    }

    .crm-links-list a {
        display: flex;
        align-items: center;
        color: #334155;
        text-decoration: none;
        font-size: 0.92rem;
        font-weight: 500;
        transition: color 0.15s ease;
    }

    .crm-links-list a:hover {
        color: #48A900;
    }

    @media (max-width: 768px) {
        .crm-hero-section {
            padding: 48px 0 40px;
        }
        .crm-article-card {
            padding: 20px;
        }
    }
</style>
@endpush

@endsection
