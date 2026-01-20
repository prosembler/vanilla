/**
 */

import { Router } from "@library/Router";
import { allAuthenticatorRoutes } from "@oauth2/AuthenticatorRoutes";
import { addComponent } from "@library/utility/componentRegistry";
import { authenticatorsSlice } from "@oauth2/AuthenticatorReducer";
import { registerReducer } from "@library/redux/reducerRegistry";
import { RouterRegistry } from "@library/Router.registry";

RouterRegistry.addRoutes(allAuthenticatorRoutes);

registerReducer(authenticatorsSlice.name, authenticatorsSlice.reducer);

addComponent("oauth2App", () => {
    return <Router sectionRoots={["/oauth2-settings"]} />;
});
