@extends('layouts.frontend')

@push('head')
@php
    $breadcrumbs = [
        ['name' => 'Home', 'url' => url('/')],
        ['name' => 'Blog', 'url' => url('/blog')],
        ['name' => $blog->title, 'url' => url('/blog/' . $blog->slug)]
    ];
@endphp
@include('partials.schema', ['schemaType' => 'breadcrumb', 'breadcrumbs' => $breadcrumbs])
@include('partials.schema', ['schemaType' => 'organization'])
@include('partials.schema', ['schemaType' => 'blogposting', 'blog' => $blog])

<style>
/* =========================================================
   BLOG DETAIL - MINIMALIST EDITORIAL DESIGN (MOBILE-FIRST)
   ========================================================= */
.article-page {
    --art-bg: #f8fafc;
    --art-surface: #ffffff;
    --art-border: #e2e8f0;
    --art-border-soft: #f1f5f9;
    --art-ink: #0f172a;
    --art-ink-2: #334155;
    --art-muted: #64748b;
    --art-brand: #0f2453;
    --art-accent: #1e3a8a;
    --art-accent-soft: #eff6ff;
    background-color: var(--art-bg);
    font-family: 'Montserrat', system-ui, -apple-system, sans-serif;
    color: var(--art-ink-2);
    overflow-x: hidden;
}

.article-page *,
.article-page *::before,
.article-page *::after {
    box-sizing: border-box;
}

/* Compact Top Breadcrumb Strip (clears fixed/absolute header cleanly) */
.article-topbar {
    background: var(--art-surface);
    border-bottom: 1px solid var(--art-border);
    padding: 104px 0 14px;
}

.article-crumb {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12.5px;
    font-weight: 500;
    color: var(--art-muted);
    margin: 0;
    padding: 0;
    list-style: none;
    white-space: nowrap;
    overflow: hidden;
}

.article-crumb li {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}

.article-crumb li.crumb-current {
    flex: 1;
    min-width: 0;
    overflow: hidden;
}

.article-crumb li.crumb-current span {
    display: block;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    color: var(--art-ink);
    font-weight: 500;
}

.article-crumb a {
    color: var(--art-muted);
    text-decoration: none;
    transition: color 0.2s ease;
}

.article-crumb a:hover {
    color: var(--art-accent);
}

.article-crumb .crumb-sep {
    font-size: 10px;
    color: #cbd5e1;
}

/* Main Content Wrapper */
.article-main {
    padding: 20px 0 48px;
}

/* Article Card */
.article-card {
    background: var(--art-surface);
    border: 1px solid var(--art-border);
    border-radius: 16px;
    padding: 20px 18px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
}

/* Article Header */
.article-header {
    padding-bottom: 18px;
    margin-bottom: 20px;
    border-bottom: 1px solid var(--art-border-soft);
}

.article-badge {
    display: inline-block;
    font-size: 10.5px;
    font-weight: 600;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--art-accent);
    background: var(--art-accent-soft);
    border: 1px solid rgba(30, 58, 138, 0.12);
    padding: 4px 11px;
    border-radius: 999px;
    margin-bottom: 12px;
}

.article-page .article-title {
    font-family: 'Montserrat', system-ui, -apple-system, sans-serif;
    font-size: 21px;
    font-weight: 600;
    line-height: 1.38;
    letter-spacing: -0.015em;
    color: var(--art-ink);
    margin: 0 0 14px;
    overflow-wrap: break-word;
}

.article-meta {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px 14px;
    font-size: 12.5px;
    font-weight: 500;
    color: var(--art-muted);
}

.article-meta-item {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.article-meta-item i {
    font-size: 12px;
    color: var(--art-accent);
    opacity: 0.85;
}

.article-meta-dot {
    width: 3px;
    height: 3px;
    border-radius: 50%;
    background: #cbd5e1;
}

/* Featured Image */
.article-cover {
    margin: 0 0 22px;
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid var(--art-border-soft);
    background: #f1f5f9;
}

.article-cover img {
    width: 100%;
    height: auto;
    max-height: 440px;
    display: block;
    object-fit: cover;
}

/* Editorial Prose Typography (overrides global style.css heavy headings) */
.article-page .article-prose {
    font-family: 'Montserrat', system-ui, -apple-system, sans-serif;
    font-size: 14.5px;
    font-weight: 400;
    line-height: 1.78;
    color: var(--art-ink-2);
    overflow-wrap: break-word;
    word-wrap: break-word;
}

.article-page .article-prose > *:first-child {
    margin-top: 0;
}

.article-page .article-prose p {
    font-family: inherit;
    font-size: inherit;
    font-weight: 400;
    line-height: inherit;
    color: inherit;
    margin: 0 0 16px;
}

.article-page .article-prose h1 {
    font-family: inherit;
    font-size: 19px;
    font-weight: 600;
    line-height: 1.38;
    letter-spacing: -0.01em;
    color: var(--art-ink);
    margin: 26px 0 12px;
}

.article-page .article-prose h2 {
    font-family: inherit;
    font-size: 17.5px;
    font-weight: 600;
    line-height: 1.4;
    letter-spacing: -0.01em;
    color: var(--art-ink);
    margin: 24px 0 10px;
}

.article-page .article-prose h3 {
    font-family: inherit;
    font-size: 16px;
    font-weight: 600;
    line-height: 1.42;
    color: var(--art-ink);
    margin: 20px 0 8px;
}

.article-page .article-prose h4,
.article-page .article-prose h5,
.article-page .article-prose h6 {
    font-family: inherit;
    font-size: 15px;
    font-weight: 600;
    line-height: 1.45;
    color: var(--art-ink);
    margin: 18px 0 8px;
}

.article-page .article-prose strong,
.article-page .article-prose b {
    font-weight: 600;
    color: var(--art-ink);
}

.article-page .article-prose a {
    color: var(--art-accent);
    text-decoration: underline;
    text-underline-offset: 3px;
    text-decoration-thickness: 1px;
}

.article-page .article-prose a:hover {
    color: var(--art-brand);
}

.article-page .article-prose ul,
.article-page .article-prose ol {
    margin: 0 0 18px !important;
    padding-left: 22px !important;
}

.article-page .article-prose ul {
    list-style-type: disc !important;
}

.article-page .article-prose ol {
    list-style-type: decimal !important;
}

.article-page .article-prose ul li {
    list-style-type: disc !important;
    display: list-item !important;
    margin-bottom: 8px;
    line-height: 1.72;
}

.article-page .article-prose ol li {
    list-style-type: decimal !important;
    display: list-item !important;
    margin-bottom: 8px;
    line-height: 1.72;
}

.article-page .article-prose ul li::marker,
.article-page .article-prose ol li::marker {
    color: var(--art-accent);
}

.article-page .article-prose h1,
.article-page .article-prose h2,
.article-page .article-prose h3,
.article-page .article-prose h4,
.article-page .article-prose [id] {
    scroll-margin-top: 100px;
}

/* TOC Bullet Box Enhancement */
.article-page .article-prose ul.article-toc-list {
    background: var(--art-bg);
    border: 1px solid var(--art-border);
    border-radius: 12px;
    padding: 14px 18px 14px 34px !important;
    margin: 10px 0 22px !important;
    list-style-type: disc !important;
}

.article-page .article-prose ul.article-toc-list li {
    list-style-type: disc !important;
    display: list-item !important;
    margin-bottom: 6px;
    font-size: 14px;
    color: var(--art-ink-2);
}

.article-page .article-prose ul.article-toc-list li:last-child {
    margin-bottom: 0;
}

.article-page .article-prose ul.article-toc-list li a {
    text-decoration: none;
    color: var(--art-ink-2);
    font-weight: 500;
}

.article-page .article-prose ul.article-toc-list li a:hover {
    color: var(--art-accent);
    text-decoration: underline;
}

/* AEO Quick Summary & Key Takeaways Box */
.article-summary-box {
    background: #f8fafc;
    border: 1px solid var(--art-border);
    border-left: 3px solid var(--art-accent);
    border-radius: 0 12px 12px 0;
    padding: 16px 18px;
    margin-bottom: 24px;
}

.article-summary-label {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    color: var(--art-accent);
    margin-bottom: 8px;
}

.article-summary-text {
    font-size: 14.5px;
    line-height: 1.72;
    color: var(--art-ink);
    margin: 0;
}

.article-takeaways-list {
    margin: 12px 0 0 !important;
    padding-left: 20px !important;
    list-style-type: disc !important;
}

.article-takeaways-list li {
    list-style-type: disc !important;
    display: list-item !important;
    font-size: 13.5px;
    line-height: 1.65;
    color: var(--art-ink-2);
    margin-bottom: 5px;
}

.article-takeaways-list li:last-child {
    margin-bottom: 0;
}

.article-takeaways-list li::marker {
    color: var(--art-accent);
}

/* AEO FAQ Section */
.article-faq-section {
    margin-top: 28px;
    padding-top: 22px;
    border-top: 1px solid var(--art-border-soft);
}

.article-faq-heading {
    font-family: 'Montserrat', system-ui, -apple-system, sans-serif;
    font-size: 17px;
    font-weight: 600;
    color: var(--art-ink);
    margin: 0 0 14px;
}

.article-faq-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.article-faq-item {
    border: 1px solid var(--art-border);
    border-radius: 12px;
    background: var(--art-bg);
    overflow: hidden;
}

.article-faq-item summary {
    padding: 13px 16px;
    font-size: 14px;
    font-weight: 600;
    color: var(--art-ink);
    cursor: pointer;
    list-style: none;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

.article-faq-item summary::-webkit-details-marker {
    display: none;
}

.article-faq-item summary::after {
    content: '+';
    font-size: 16px;
    font-weight: 500;
    color: var(--art-accent);
    flex-shrink: 0;
}

.article-faq-item[open] summary::after {
    content: '−';
}

.article-faq-answer {
    padding: 0 16px 14px;
    font-size: 13.8px;
    line-height: 1.7;
    color: var(--art-ink-2);
    border-top: 1px solid var(--art-border-soft);
    padding-top: 10px;
}

.article-page .article-prose blockquote {
    margin: 20px 0;
    padding: 14px 16px;
    border-left: 3px solid var(--art-accent);
    background: var(--art-bg);
    border-radius: 0 10px 10px 0;
    color: var(--art-ink-2);
    font-size: 14.5px;
    line-height: 1.7;
}

.article-page .article-prose blockquote p:last-child {
    margin-bottom: 0;
}

.article-page .article-prose img {
    max-width: 100%;
    height: auto !important;
    border-radius: 10px;
    margin: 16px 0;
    display: block;
}

.article-page .article-prose table {
    display: block;
    width: 100%;
    max-width: 100%;
    overflow-x: auto;
    border-collapse: collapse;
    margin: 18px 0;
    font-size: 13.5px;
}

.article-page .article-prose th,
.article-page .article-prose td {
    border: 1px solid var(--art-border);
    padding: 9px 12px;
    text-align: left;
}

.article-page .article-prose th {
    background: var(--art-bg);
    font-weight: 600;
    color: var(--art-ink);
}

.article-page .article-prose hr {
    border: 0;
    border-top: 1px solid var(--art-border);
    margin: 24px 0;
}

/* Tags & Share Footer */
.article-footer {
    margin-top: 26px;
    padding-top: 18px;
    border-top: 1px solid var(--art-border-soft);
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.article-tags {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px;
}

.article-footer-label {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: var(--art-muted);
    margin-right: 4px;
}

.article-tag-pill {
    display: inline-block;
    font-size: 12px;
    font-weight: 500;
    color: var(--art-ink-2);
    background: var(--art-border-soft);
    border: 1px solid var(--art-border);
    padding: 4px 11px;
    border-radius: 999px;
    text-decoration: none;
    transition: all 0.2s ease;
}

.article-tag-pill:hover {
    background: var(--art-accent-soft);
    border-color: rgba(30, 58, 138, 0.2);
    color: var(--art-accent);
}

.article-share {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
}

.share-btn {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    border: 1px solid var(--art-border);
    background: var(--art-surface);
    color: var(--art-ink-2);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 13.5px;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.2s ease;
    padding: 0;
}

.share-btn:hover {
    border-color: var(--art-accent);
    background: var(--art-accent-soft);
    color: var(--art-accent);
    transform: translateY(-1px);
}

.share-btn.share-wa:hover {
    border-color: #16a34a;
    background: #f0fdf4;
    color: #16a34a;
}

.share-copy-status {
    font-size: 11.5px;
    font-weight: 500;
    color: #16a34a;
    opacity: 0;
    transition: opacity 0.2s ease;
}

.share-copy-status.is-visible {
    opacity: 1;
}

/* Sidebar */
.article-sidebar {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.sidebar-box {
    background: var(--art-surface);
    border: 1px solid var(--art-border);
    border-radius: 16px;
    padding: 18px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
}

.sidebar-title {
    font-family: 'Montserrat', system-ui, -apple-system, sans-serif;
    font-size: 14px;
    font-weight: 600;
    color: var(--art-ink);
    margin: 0 0 14px;
    padding-bottom: 10px;
    border-bottom: 1px solid var(--art-border-soft);
    display: flex;
    align-items: center;
    gap: 8px;
}

.sidebar-title::before {
    content: '';
    width: 3px;
    height: 14px;
    border-radius: 2px;
    background: var(--art-accent);
    flex-shrink: 0;
}

.sidebar-search-form {
    position: relative;
}

.sidebar-search-input {
    width: 100%;
    height: 42px;
    padding: 0 40px 0 14px;
    border-radius: 10px;
    border: 1px solid var(--art-border);
    background: var(--art-bg);
    font-family: inherit;
    font-size: 13.5px;
    color: var(--art-ink);
    outline: none;
    transition: border-color 0.2s ease, background-color 0.2s ease;
}

.sidebar-search-input:focus {
    border-color: var(--art-accent);
    background: var(--art-surface);
}

.sidebar-search-btn {
    position: absolute;
    right: 6px;
    top: 50%;
    transform: translateY(-50%);
    width: 32px;
    height: 32px;
    border: none;
    background: transparent;
    color: var(--art-muted);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}

.sidebar-search-btn:hover {
    color: var(--art-accent);
}

.sidebar-service-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.sidebar-service-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 10px 12px;
    border-radius: 10px;
    background: var(--art-bg);
    border: 1px solid transparent;
    color: var(--art-ink-2);
    font-size: 13px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s ease;
}

.sidebar-service-link:hover {
    background: var(--art-accent-soft);
    border-color: rgba(30, 58, 138, 0.14);
    color: var(--art-accent);
}

.sidebar-service-link i {
    font-size: 10px;
    color: var(--art-muted);
    flex-shrink: 0;
}

.sidebar-recent-list {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.sidebar-recent-item {
    display: flex;
    align-items: center;
    gap: 12px;
}

.sidebar-recent-thumb {
    width: 58px;
    height: 58px;
    border-radius: 10px;
    overflow: hidden;
    flex-shrink: 0;
    background: var(--art-border-soft);
    border: 1px solid var(--art-border);
}

.sidebar-recent-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.sidebar-recent-date {
    display: block;
    font-size: 11px;
    font-weight: 500;
    color: var(--art-muted);
    margin-bottom: 3px;
}

.sidebar-recent-title {
    font-family: inherit;
    font-size: 13px;
    font-weight: 600;
    line-height: 1.4;
    margin: 0;
}

.sidebar-recent-title a {
    color: var(--art-ink);
    text-decoration: none;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.sidebar-recent-title a:hover {
    color: var(--art-accent);
}

.sidebar-follow-box {
    background: linear-gradient(135deg, #0f2453 0%, #1e3a8a 100%);
    border-radius: 16px;
    padding: 20px;
    color: #ffffff;
}

.sidebar-follow-title {
    font-family: inherit;
    font-size: 14.5px;
    font-weight: 600;
    color: #ffffff;
    margin: 0 0 6px;
}

.sidebar-follow-desc {
    font-size: 12.5px;
    line-height: 1.55;
    color: rgba(255, 255, 255, 0.78);
    margin: 0 0 14px;
}

.sidebar-follow-links {
    display: flex;
    gap: 10px;
}

.sidebar-follow-btn {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.16);
    color: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    text-decoration: none;
    transition: all 0.2s ease;
}

.sidebar-follow-btn:hover {
    background: #ffffff;
    color: var(--art-brand);
}

/* Related Articles Section */
.related-section {
    background: #f1f5f9;
    border-top: 1px solid var(--art-border);
    padding: 44px 0 52px;
}

.related-header {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 4px;
    margin-bottom: 24px;
}

.related-eyebrow {
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--art-accent);
}

.related-heading {
    font-family: 'Montserrat', system-ui, -apple-system, sans-serif;
    font-size: 20px;
    font-weight: 600;
    color: var(--art-ink);
    margin: 0;
}

.related-card {
    background: var(--art-surface);
    border: 1px solid var(--art-border);
    border-radius: 14px;
    overflow: hidden;
    height: 100%;
    display: flex;
    flex-direction: column;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}

.related-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
}

.related-card-img {
    aspect-ratio: 16 / 10;
    overflow: hidden;
    background: #e2e8f0;
}

.related-card-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.4s ease;
}

.related-card:hover .related-card-img img {
    transform: scale(1.04);
}

.related-card-body {
    padding: 16px 18px 18px;
    display: flex;
    flex-direction: column;
    flex: 1;
}

.related-card-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    font-size: 11.5px;
    font-weight: 500;
    color: var(--art-muted);
    margin-bottom: 8px;
}

.related-card-meta i {
    color: var(--art-accent);
    margin-right: 4px;
}

.related-card-title {
    font-family: inherit;
    font-size: 15px;
    font-weight: 600;
    line-height: 1.45;
    margin: 0 0 14px;
}

.related-card-title a {
    color: var(--art-ink);
    text-decoration: none;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.related-card-title a:hover {
    color: var(--art-accent);
}

.related-card-link {
    margin-top: auto;
    padding-top: 12px;
    border-top: 1px solid var(--art-border-soft);
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 12.5px;
    font-weight: 600;
    color: var(--art-accent);
    text-decoration: none;
}

.related-card-link i {
    font-size: 11px;
    transition: transform 0.2s ease;
}

.related-card:hover .related-card-link i {
    transform: translateX(3px);
}

/* Tablet & Desktop Enhancements */
@media (min-width: 768px) {
    .article-topbar {
        padding: 108px 0 16px;
    }

    .article-main {
        padding: 32px 0 64px;
    }

    .article-card {
        border-radius: 20px;
        padding: 32px 34px;
    }

    .article-page .article-title {
        font-size: 28px;
        line-height: 1.3;
    }

    .article-cover {
        border-radius: 14px;
        margin-bottom: 28px;
    }

    .article-page .article-prose {
        font-size: 15.5px;
        line-height: 1.82;
    }

    .article-page .article-prose h1 {
        font-size: 23px;
    }

    .article-page .article-prose h2 {
        font-size: 20px;
    }

    .article-page .article-prose h3 {
        font-size: 17.5px;
    }

    .article-footer {
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
    }

    .related-section {
        padding: 56px 0 64px;
    }

    .related-header {
        align-items: center;
        text-align: center;
        margin-bottom: 32px;
    }

    .related-heading {
        font-size: 24px;
    }
}

@media (min-width: 992px) {
    .article-topbar {
        padding: 116px 0 16px;
    }

    .article-card {
        padding: 38px 42px;
    }

    .article-page .article-title {
        font-size: 32px;
        line-height: 1.28;
    }

    .article-sidebar {
        position: sticky;
        top: 100px;
        gap: 20px;
    }

    .sidebar-box {
        padding: 22px;
    }
}
</style>
@endpush

@section('content')
@php
    $plainText = trim(strip_tags($blog->content ?? ''));
    $wordCount = $plainText !== '' ? count(preg_split('/\s+/u', $plainText, -1, PREG_SPLIT_NO_EMPTY)) : 0;
    $readMinutes = max(1, (int) ceil($wordCount / 200));
    $shareUrl = urlencode(url('/blog/' . $blog->slug));
    $shareTitle = urlencode($blog->title);
    $rawUrl = url('/blog/' . $blog->slug);
    $takeawayLines = !empty($blog->aeo_key_takeaways)
        ? array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $blog->aeo_key_takeaways))))
        : [];
    $faqItems = is_array($blog->aeo_faqs ?? null)
        ? array_values(array_filter($blog->aeo_faqs, fn ($f) => !empty($f['question']) && !empty($f['answer'])))
        : [];
@endphp

<div class="article-page">
    <!--================= Compact Breadcrumb Bar =================-->
    <div class="article-topbar">
        <div class="container">
            <ol class="article-crumb" aria-label="Breadcrumb">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><i class="fa-light fa-angle-right crumb-sep"></i></li>
                <li><a href="{{ route('blog') }}">Blog</a></li>
                <li><i class="fa-light fa-angle-right crumb-sep"></i></li>
                <li class="crumb-current"><span>{{ $blog->title }}</span></li>
            </ol>
        </div>
    </div>

    <!--================= Minimalist Article Detail =================-->
    <section class="article-main">
        <div class="container">
            <div class="row g-4">
                <!-- MAIN ARTICLE COLUMN -->
                <div class="col-lg-8">
                    <article class="article-card">
                        <header class="article-header">
                            <span class="article-badge">Berita &amp; Wawasan</span>
                            <h1 class="article-title">{{ $blog->title }}</h1>

                            <div class="article-meta">
                                <span class="article-meta-item">
                                    <i class="fa-regular fa-user"></i>
                                    {{ $blog->author ?? 'Admin BIJP' }}
                                </span>
                                <span class="article-meta-dot" aria-hidden="true"></span>
                                <span class="article-meta-item">
                                    <i class="fa-regular fa-calendar"></i>
                                    {{ $blog->created_at->format('d M Y') }}
                                </span>
                                <span class="article-meta-dot" aria-hidden="true"></span>
                                <span class="article-meta-item">
                                    <i class="fa-regular fa-clock"></i>
                                    {{ $readMinutes }} mnt baca
                                </span>
                                @if(!empty($blog->geo_target_area))
                                <span class="article-meta-dot" aria-hidden="true"></span>
                                <span class="article-meta-item">
                                    <i class="fa-regular fa-location-dot"></i>
                                    {{ $blog->geo_target_area }}
                                </span>
                                @endif
                            </div>
                        </header>

                        @if($blog->image)
                        <figure class="article-cover">
                            <img loading="lazy" src="{{ Str::startsWith($blog->image, 'http') ? $blog->image : asset($blog->image) }}" alt="{{ $blog->image_alt ?: $blog->title }}">
                        </figure>
                        @endif

                        @if(!empty($blog->aeo_direct_answer) || !empty($takeawayLines))
                        <div class="article-summary-box">
                            <div class="article-summary-label">
                                <i class="fa-regular fa-sparkles"></i>
                                Ringkasan Cepat
                            </div>
                            @if(!empty($blog->aeo_direct_answer))
                            <p class="article-summary-text">{{ $blog->aeo_direct_answer }}</p>
                            @endif
                            @if(!empty($takeawayLines))
                            <ul class="article-takeaways-list">
                                @foreach($takeawayLines as $point)
                                    <li>{{ ltrim($point, "•-* ") }}</li>
                                @endforeach
                            </ul>
                            @endif
                        </div>
                        @endif

                        <div class="article-prose" id="articleProseBody">
                            {!! $blog->content !!}
                        </div>

                        @if(!empty($faqItems))
                        <section class="article-faq-section" aria-label="Pertanyaan Umum">
                            <h3 class="article-faq-heading">Pertanyaan Umum (FAQ)</h3>
                            <div class="article-faq-list">
                                @foreach($faqItems as $idx => $faq)
                                <details class="article-faq-item" {{ $idx === 0 ? 'open' : '' }}>
                                    <summary>{{ $faq['question'] }}</summary>
                                    <div class="article-faq-answer">{{ $faq['answer'] }}</div>
                                </details>
                                @endforeach
                            </div>
                        </section>
                        @endif

                        <footer class="article-footer">
                            <div class="article-tags">
                                @if($blog->meta_keywords)
                                    <span class="article-footer-label">Tags</span>
                                    @foreach(explode(',', $blog->meta_keywords) as $keyword)
                                        @if(trim($keyword) !== '')
                                        <a href="{{ route('blog') }}?tag={{ urlencode(trim($keyword)) }}" class="article-tag-pill">#{{ trim($keyword) }}</a>
                                        @endif
                                    @endforeach
                                @endif
                            </div>

                            <div class="article-share">
                                <span class="article-footer-label">Bagikan</span>
                                <a href="https://wa.me/?text={{ $shareTitle }}%20{{ $shareUrl }}" target="_blank" rel="noopener noreferrer" class="share-btn share-wa" title="Bagikan ke WhatsApp" aria-label="Bagikan ke WhatsApp">
                                    <i class="fa-brands fa-whatsapp"></i>
                                </a>
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener noreferrer" class="share-btn" title="Bagikan ke Facebook" aria-label="Bagikan ke Facebook">
                                    <i class="fa-brands fa-facebook-f"></i>
                                </a>
                                <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}" target="_blank" rel="noopener noreferrer" class="share-btn" title="Bagikan ke X" aria-label="Bagikan ke X">
                                    <i class="fa-brands fa-x-twitter"></i>
                                </a>
                                <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ $shareUrl }}&title={{ $shareTitle }}" target="_blank" rel="noopener noreferrer" class="share-btn" title="Bagikan ke LinkedIn" aria-label="Bagikan ke LinkedIn">
                                    <i class="fa-brands fa-linkedin-in"></i>
                                </a>
                                <button type="button" class="share-btn" id="copyArticleLinkBtn" data-url="{{ $rawUrl }}" title="Salin tautan" aria-label="Salin tautan">
                                    <i class="fa-regular fa-link"></i>
                                </button>
                                <span class="share-copy-status" id="copyArticleLinkStatus">Tersalin</span>
                            </div>
                        </footer>
                    </article>
                </div>

                <!-- SIDEBAR COLUMN -->
                <aside class="col-lg-4">
                    <div class="article-sidebar">
                        <!-- Search Widget -->
                        <div class="sidebar-box">
                            <h4 class="sidebar-title">Pencarian</h4>
                            <form action="{{ route('blog') }}" method="GET" class="sidebar-search-form">
                                <input type="text" name="search" placeholder="Cari artikel..." value="{{ request('search') }}" class="sidebar-search-input">
                                <button type="submit" class="sidebar-search-btn" aria-label="Cari">
                                    <i class="fa-regular fa-magnifying-glass"></i>
                                </button>
                            </form>
                        </div>

                        <!-- Service Category Widget -->
                        <div class="sidebar-box">
                            <h4 class="sidebar-title">Layanan Presisi</h4>
                            <ul class="sidebar-service-list">
                                @php
                                    $services = \App\Models\Service::latest()->take(5)->get();
                                @endphp
                                @foreach($services as $s)
                                <li>
                                    <a href="{{ url('/services/' . $s->slug) }}" class="sidebar-service-link">
                                        <span>{{ $s->name }}</span>
                                        <i class="fa-regular fa-chevron-right"></i>
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                        </div>

                        <!-- Recent Posts Widget -->
                        @if($relatedBlogs && $relatedBlogs->count() > 0)
                        <div class="sidebar-box">
                            <h4 class="sidebar-title">Artikel Terkini</h4>
                            <div class="sidebar-recent-list">
                                @foreach($relatedBlogs->take(3) as $related)
                                <div class="sidebar-recent-item">
                                    <a href="{{ url('/blog/' . $related->slug) }}" class="sidebar-recent-thumb">
                                        @if($related->image)
                                        <img loading="lazy" src="{{ Str::startsWith($related->image, 'http') ? $related->image : asset($related->image) }}" alt="{{ $related->image_alt ?: $related->title }}">
                                        @else
                                        <img loading="lazy" src="{{ asset('assets/images/blog-placeholder.jpg') }}" alt="{{ $related->image_alt ?: $related->title }}">
                                        @endif
                                    </a>
                                    <div>
                                        <span class="sidebar-recent-date">{{ $related->created_at->format('d M Y') }}</span>
                                        <h5 class="sidebar-recent-title">
                                            <a href="{{ url('/blog/' . $related->slug) }}">{{ Str::limit($related->title, 55) }}</a>
                                        </h5>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Follow Us Widget -->
                        <div class="sidebar-follow-box">
                            <h4 class="sidebar-follow-title">Ikuti Kami</h4>
                            <p class="sidebar-follow-desc">Dapatkan update terbaru seputar manufaktur &amp; komponen presisi.</p>
                            <div class="sidebar-follow-links">
                                <a href="https://facebook.com/pt_bijp" target="_blank" rel="noopener noreferrer" class="sidebar-follow-btn" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                                <a href="https://tiktok.com/@pt_bijp" target="_blank" rel="noopener noreferrer" class="sidebar-follow-btn" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a>
                                <a href="https://instagram.com/pt_bijp" target="_blank" rel="noopener noreferrer" class="sidebar-follow-btn" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <!--================= Other Blogs Section =================-->
    @if($relatedBlogs && $relatedBlogs->count() > 0)
    <section id="other-blogs" class="related-section">
        <div class="container">
            <div class="related-header">
                <span class="related-eyebrow">Rekomendasi</span>
                <h3 class="related-heading">Artikel Lainnya</h3>
            </div>
            <div class="row g-3 g-md-4">
                @foreach($relatedBlogs->take(3) as $related)
                <div class="col-lg-4 col-md-6">
                    <article class="related-card">
                        <a href="{{ url('/blog/' . $related->slug) }}" class="related-card-img">
                            @php
                                $relImg = $related->image
                                    ? (Str::startsWith($related->image, 'http') ? $related->image : asset($related->image))
                                    : asset('assets/images/blog-placeholder.jpg');
                            @endphp
                            <img loading="lazy" src="{{ $relImg }}" alt="{{ $related->image_alt ?: $related->title }}">
                        </a>
                        <div class="related-card-body">
                            <div class="related-card-meta">
                                <span><i class="fa-regular fa-calendar"></i>{{ $related->created_at->format('d M Y') }}</span>
                                <span><i class="fa-regular fa-user"></i>{{ $related->author ?? 'Admin' }}</span>
                            </div>
                            <h4 class="related-card-title">
                                <a href="{{ url('/blog/' . $related->slug) }}">{{ Str::limit($related->title, 70) }}</a>
                            </h4>
                            <a href="{{ url('/blog/' . $related->slug) }}" class="related-card-link">
                                Baca Selengkapnya
                                <i class="fa-regular fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
</div>

@include('partials.cta')

@push('js')
<script>
// Ensure TOC ("Daftar Isi") always renders crisp bullet points
(function() {
    function enhanceTocBullets() {
        var prose = document.getElementById('articleProseBody');
        if (!prose) return;

        // 1. Force list-style disc on any ul inside article prose (even if inline style tried to hide it)
        prose.querySelectorAll('ul').forEach(function(ul) {
            ul.style.removeProperty('list-style');
            ul.style.removeProperty('list-style-type');
            ul.querySelectorAll('li').forEach(function(li) {
                li.style.removeProperty('list-style');
                li.style.removeProperty('list-style-type');
            });
        });

        // 2. Locate "Daftar Isi" / "Table of Contents" / "TOC" heading and normalize its items into a bulleted list
        var candidates = prose.querySelectorAll('h1, h2, h3, h4, h5, p, div, strong');
        candidates.forEach(function(el) {
            var text = (el.textContent || '').trim();
            if (!/^(daftar isi|table of contents|toc)\s*:?$/i.test(text)) return;

            // If <strong> is sole child inside <p>, promote anchor element to <p>
            var anchor = el;
            if (el.tagName === 'STRONG' && el.parentElement && el.parentElement.tagName === 'P') {
                if ((el.parentElement.textContent || '').trim() === text) {
                    anchor = el.parentElement;
                }
            }

            var next = anchor.nextElementSibling;
            if (!next) return;

            if (next.tagName === 'UL' || next.tagName === 'OL') {
                next.classList.add('article-toc-list');
                return;
            }

            // If TOC items are inside a wrapper div without ul, or consecutive <p> tags
            var collectNodes = [];
            var cursor = next;
            while (cursor && !/^H[1-6]$/.test(cursor.tagName) && cursor.tagName !== 'HR') {
                if (cursor.tagName === 'UL' || cursor.tagName === 'OL') {
                    cursor.classList.add('article-toc-list');
                    return;
                }
                if (cursor.tagName === 'P' || cursor.tagName === 'DIV') {
                    var itemText = (cursor.textContent || '').trim();
                    // Stop if a long paragraph of article body starts
                    if (itemText.length > 160 && !cursor.querySelector('a[href^="#"]')) break;
                    if (itemText !== '') collectNodes.push(cursor);
                }
                cursor = cursor.nextElementSibling;
            }

            if (collectNodes.length >= 2) {
                var ul = document.createElement('ul');
                ul.className = 'article-toc-list';

                collectNodes.forEach(function(node) {
                    // Handle <p>line1<br>line2</p> or single-line <p>
                    var htmlParts = node.innerHTML.split(/<br\s*\/?>/i);
                    if (htmlParts.length > 1) {
                        htmlParts.forEach(function(part) {
                            var tmp = document.createElement('div');
                            tmp.innerHTML = part.trim();
                            if ((tmp.textContent || '').trim() !== '') {
                                var li = document.createElement('li');
                                li.innerHTML = tmp.innerHTML;
                                ul.appendChild(li);
                            }
                        });
                    } else if (node.tagName === 'DIV' && node.querySelectorAll('p, a').length > 1 && node.children.length > 1) {
                        Array.from(node.children).forEach(function(child) {
                            if ((child.textContent || '').trim() !== '') {
                                var li = document.createElement('li');
                                li.innerHTML = child.tagName === 'A' ? child.outerHTML : child.innerHTML;
                                ul.appendChild(li);
                            }
                        });
                    } else {
                        var li = document.createElement('li');
                        li.innerHTML = node.innerHTML;
                        ul.appendChild(li);
                    }
                    node.remove();
                });

                anchor.insertAdjacentElement('afterend', ul);
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', enhanceTocBullets);
    } else {
        enhanceTocBullets();
    }
})();

// Copy article link button
(function() {
    var copyBtn = document.getElementById('copyArticleLinkBtn');
    var copyStatus = document.getElementById('copyArticleLinkStatus');
    if (copyBtn && copyStatus) {
        copyBtn.addEventListener('click', function() {
            var url = copyBtn.getAttribute('data-url');
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(url).then(function() {
                    copyStatus.classList.add('is-visible');
                    setTimeout(function() {
                        copyStatus.classList.remove('is-visible');
                    }, 2000);
                });
            }
        });
    }
})();

// Track blog view
(function() {
    function trackBlog() {
        if (typeof window.trackBlogView === 'function') {
            window.trackBlogView({{ $blog->id }});
        } else {
            setTimeout(trackBlog, 100);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', trackBlog);
    } else {
        trackBlog();
    }
})();
</script>
@endpush
@endsection
