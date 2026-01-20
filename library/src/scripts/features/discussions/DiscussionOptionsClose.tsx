/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

import { IDiscussion } from "@dashboard/@types/api/discussion";
import { useDiscussionPatch } from "@library/features/discussions/discussionHooks";
import DropDownSwitchButton from "@library/flyouts/DropDownSwitchButton";
import { t } from "@vanilla/i18n";
import React from "react";

interface IProps {
    discussion: IDiscussion;
    onSuccess?: () => Promise<void>;
}

export function DiscussionOptionsClose(props: IProps) {
    const { onSuccess } = props;
    const { discussionID, closed } = props.discussion;
    const { patchDiscussion, isLoading } = useDiscussionPatch(discussionID, "close");

    return (
        <DropDownSwitchButton
            label={closed ? t("Closed") : t("Close")}
            isLoading={isLoading}
            onClick={async () => {
                await patchDiscussion({ closed: !closed });
                !!onSuccess && (await onSuccess());
            }}
            status={closed}
        />
    );
}
