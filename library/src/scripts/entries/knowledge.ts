/**
 * @author Maneesh Chiba <maneesh.chiba@vanillaforums.com>
 */

import { onPageViewWithContext } from "@library/analytics/AnalyticsData";
import { trackPageView, trackLink } from "@library/analytics/tracking";

// Page view tracking occurs through these custom events with specific types
onPageViewWithContext((event: CustomEvent) => {
    trackPageView(window.location.href, event.detail);
});

trackLink();
