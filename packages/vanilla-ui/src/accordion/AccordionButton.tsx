/**
 * @author Maneesh Chiba <maneesh.chiba@vanillaforums.com>
 */

import * as Reach from "@reach/accordion";
import React from "react";
import * as Polymorphic from "../polymorphic";

export const AccordionButton: Polymorphic.ForwardRefComponent<
    "button",
    { children?: React.ReactNode; className?: string }
> = Reach.AccordionButton as any;
