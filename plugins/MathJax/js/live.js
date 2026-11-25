
/*
 * MathJax Plugin: live js
 *
 * This javascript ensures that newly added content is immediately "jaxed" when
 * loaded via dom manipulation.
 *
 * @author Tim Gunter <tim@vanillaforums.com>
 * @package addons
 */

jQuery(document).on('CommentAdded', function () {
    MathJax.Hub.Queue(["Typeset", MathJax.Hub]);
});

jQuery('form').on('PreviewLoaded', function() {
    MathJax.Hub.Queue(["Typeset", MathJax.Hub]);
});
