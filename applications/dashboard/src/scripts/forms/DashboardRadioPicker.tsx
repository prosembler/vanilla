/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

import { dashboardFormGroupClasses } from "@dashboard/forms/DashboardFormGroup.classes";
import { useDashboardFormStyle } from "@dashboard/forms/DashboardFormStyleContext";
import { DashboardInputWrap } from "@dashboard/forms/DashboardInputWrap";
import { cx } from "@emotion/css";
import { RadioPicker } from "@library/forms/RadioPicker";

type IProps = React.ComponentProps<typeof RadioPicker> & {
    className?: string;
};

export function DashboardRadioPicker(props: IProps) {
    const { className, ...restProps } = props;
    const { compact } = useDashboardFormStyle();
    return (
        <DashboardInputWrap className={props.className}>
            <RadioPicker compact={compact} {...restProps} />
        </DashboardInputWrap>
    );
}
