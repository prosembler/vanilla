/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

import { openApiClasses } from "@library/openapi/OpenApiClasses";

export function OpenApiEnumList(props: { enumValues: string[] }) {
    const classes = openApiClasses();
    return (
        <ul className={classes.enumList}>
            {props.enumValues.map((value) => (
                <li className={classes.enumItem} key={value}>
                    {value}
                </li>
            ))}
        </ul>
    );
}
