/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

import type { ISiteTotalCount, ISiteTotalsContainer } from "@library/siteTotals/SiteTotals.variables";

namespace SiteTotalsFragmentInjectable {
    export interface Props {
        totals: ISiteTotalCount[];
        containerOptions?: {
            background?: {
                color?: string;
                image?: string;
            };
            alignment?: ISiteTotalsContainer["alignment"];
            textColor?: string;
        };
        formatNumbers?: boolean;
    }
}

const SiteTotalsFragmentInjectable = {};

export default SiteTotalsFragmentInjectable;
