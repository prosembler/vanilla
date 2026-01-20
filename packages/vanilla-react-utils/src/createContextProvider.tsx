/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

import React, { useContext } from "react";

/**
 * Create a react context, provider, and use function.
 */
export function createProvider<
    ContextValueType extends object,
    ProviderPropTypes extends { children: React.ReactNode } = { children: React.ReactNode },
>(
    defaultValue: ContextValueType,
    valueCalculator: (props: ProviderPropTypes) => ContextValueType,
    displayName?: string,
) {
    const context = React.createContext<ContextValueType>(defaultValue);
    const useContextValue = () => {
        useContext(context);
    };

    function CreatedProvider(props: ProviderPropTypes) {
        const value = valueCalculator(props);
        return <context.Provider value={value}>{props.children}</context.Provider>;
    }

    return [CreatedProvider, useContextValue];
}
