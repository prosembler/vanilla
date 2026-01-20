/**
 * @author Dominic Lacaille <dominic.lacaille@vanillaforums.com>
 */

export function mergeRefs<T = any>(
    ...refs: Array<React.MutableRefObject<T> | React.LegacyRef<T> | undefined>
): React.RefCallback<T> {
    return (value) => {
        refs.forEach((ref) => {
            if (ref == undefined) {
                return;
            }

            if (typeof ref === "function") {
                ref(value);
            } else if (ref != null) {
                (ref as React.MutableRefObject<T | null>).current = value;
            }
        });
    };
}
