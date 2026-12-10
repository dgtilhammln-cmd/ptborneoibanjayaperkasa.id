/**
 * Tracking Helper Script
 * Automatically tracks CTA clicks on the website
 */

(function() {
    'use strict';

    const AI_PATTERNS = [
        { name: 'ChatGPT', tokens: ['chatgpt.com', 'chat.openai.com', 'openai.com', 'chatgpt', 'openai'] },
        { name: 'Perplexity', tokens: ['perplexity.ai', 'perplexity'] },
        { name: 'Google Gemini', tokens: ['gemini.google.com', 'bard.google.com', 'aistudio.google.com', 'gemini'] },
        { name: 'Claude', tokens: ['claude.ai', 'anthropic.com', 'claude'] },
        { name: 'Microsoft Copilot', tokens: ['copilot.microsoft.com', 'edgeservices.bing.com', 'copilot'] },
        { name: 'Grok', tokens: ['grok.com', 'x.ai', 'grok'] },
        { name: 'DeepSeek', tokens: ['deepseek.com', 'chat.deepseek.com', 'deepseek'] },
        { name: 'Meta AI', tokens: ['meta.ai', 'metaai'] },
        { name: 'You.com', tokens: ['you.com'] },
        { name: 'Poe', tokens: ['poe.com'] },
        { name: 'Phind', tokens: ['phind.com'] },
        { name: 'Kagi', tokens: ['kagi.com'] }
    ];

    function detectAiFromString(str) {
        if (!str) return null;
        const lower = String(str).toLowerCase();
        for (const p of AI_PATTERNS) {
            for (const token of p.tokens) {
                if (lower.includes(token)) return p.name;
            }
        }
        return null;
    }

    (function persistAttribution() {
        try {
            const params = new URLSearchParams(window.location.search);
            const utmSource = params.get('utm_source');
            const utmMedium = params.get('utm_medium');
            const utmCampaign = params.get('utm_campaign');
            const referrer = document.referrer || '';

            if (utmSource) {
                sessionStorage.setItem('bijp_utm_source', utmSource);
                document.cookie = 'bijp_utm_source=' + encodeURIComponent(utmSource) + '; path=/; SameSite=Lax';
            }
            if (utmMedium) sessionStorage.setItem('bijp_utm_medium', utmMedium);
            if (utmCampaign) sessionStorage.setItem('bijp_utm_campaign', utmCampaign);

            const aiSource = detectAiFromString(utmSource) || detectAiFromString(referrer);
            if (aiSource) {
                sessionStorage.setItem('bijp_ai_source', aiSource);
                document.cookie = 'bijp_ai_source=' + encodeURIComponent(aiSource) + '; path=/; SameSite=Lax';
                if (!utmSource && referrer) {
                    try {
                        const refHost = new URL(referrer).hostname;
                        if (refHost && !sessionStorage.getItem('bijp_utm_source')) {
                            sessionStorage.setItem('bijp_utm_source', refHost);
                            document.cookie = 'bijp_utm_source=' + encodeURIComponent(refHost) + '; path=/; SameSite=Lax';
                        }
                    } catch (e) {}
                }
            }
        } catch (e) {}
    })();

    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    }

    function toFormData(payload) {
        const formData = new FormData();
        Object.entries(payload).forEach(([key, value]) => {
            if (value !== undefined && value !== null) {
                formData.append(key, value);
            }
        });
        return formData;
    }

    function sendTracking(url, payload) {
        const csrfToken = getCsrfToken();
        if (!csrfToken) {
            return Promise.resolve(false);
        }

        const requestPayload = {
            ...payload,
            _token: csrfToken,
        };

        if (navigator.sendBeacon) {
            const success = navigator.sendBeacon(url, toFormData(requestPayload));
            if (success) {
                return Promise.resolve(true);
            }
        }

        return fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            credentials: 'same-origin',
            keepalive: true,
            body: JSON.stringify(requestPayload),
        }).then(() => true).catch((err) => {
            console.warn('Tracking request failed:', err);
            return false;
        });
    }

    // Track CTA click
    function trackCtaClick(ctaType, ctaLabel, ctaUrl, pagePath) {
        return sendTracking('/api/track/cta', {
            cta_type: ctaType,
            cta_label: ctaLabel || null,
            cta_url: ctaUrl || null,
            page_path: pagePath || window.location.pathname,
        });
    }

    // Track blog view
    function trackBlogView(blogId) {
        return sendTracking(`/api/track/blog/${blogId}`, {});
    }

    // Auto-track CTA clicks with event delegation
    document.addEventListener('click', function(event) {
        const trackedElement = event.target.closest('[data-track-cta]');
        if (trackedElement) {
            const ctaType = trackedElement.getAttribute('data-track-cta');
            const ctaLabel = trackedElement.getAttribute('data-track-label') || trackedElement.textContent.trim();
            const ctaUrl = trackedElement.getAttribute('href') || trackedElement.getAttribute('data-track-url');
            trackCtaClick(ctaType, ctaLabel, ctaUrl);
            return;
        }

        const link = event.target.closest('a');
        if (!link) {
            return;
        }

        if (link.matches('a[href*="wa.me"], a[href*="whatsapp.com"]')) {
            const ctaLabel = link.textContent.trim() || 'WhatsApp';
            const ctaUrl = link.getAttribute('href');
            trackCtaClick('whatsapp', ctaLabel, ctaUrl);
            return;
        }

        if (link.matches('a[href^="tel:"]')) {
            const ctaLabel = link.textContent.trim() || 'Phone';
            const ctaUrl = link.getAttribute('href');
            trackCtaClick('phone', ctaLabel, ctaUrl);
            return;
        }

        if (link.matches('a[href^="mailto:"]')) {
            const ctaLabel = link.textContent.trim() || 'Email';
            const ctaUrl = link.getAttribute('href');
            trackCtaClick('email', ctaLabel, ctaUrl);
            return;
        }
    });

    // Expose functions globally for manual tracking
    window.trackCtaClick = trackCtaClick;
    window.trackBlogView = trackBlogView;
})();

