/**
 */

import { PermissionChecker, hasPermission } from "@library/features/users/Permission";

/**
 * Check if the current user can view other users.
 */
export function hasUserViewPermission(permissionChecker: PermissionChecker = hasPermission) {
    return permissionChecker([
        // Any of these permissions will suffice.
        "profiles.view",

        // These ones give access to extra personal information.
        "users.add",
        "users.edit",
        "users.delete",
    ]);
}
