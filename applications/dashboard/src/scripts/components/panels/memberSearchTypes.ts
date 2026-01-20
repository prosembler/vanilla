/**
 */

export interface IMemberSearchTypes {
    username?: string;
    email?: string;
    roleIDs?: number[];
    profileFields?: {
        [key: string]: any;
    };
}
