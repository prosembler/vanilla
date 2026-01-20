/**
 * @author Mihran Abrahamian <mihran.abrahamian@vanillaforums.com>
 */

import { registerWidgetOverviews } from "@dashboard/layout/overview/LayoutOverview";
import AnswerThreadAssetPreview from "@QnA/asset/AnswerThreadAsset.preview";

registerWidgetOverviews({
    AnswerThreadAsset: AnswerThreadAssetPreview,
});
