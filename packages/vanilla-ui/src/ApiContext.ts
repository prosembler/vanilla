/**
 * @author Adam Charron <adam.c@vanillaforums.com>
 */

import Axios, { AxiosInstance } from "axios";
import React, { useContext } from "react";

export const ApiContext = React.createContext<AxiosInstance>(Axios);

export function useApiContext() {
    return useContext(ApiContext);
}
