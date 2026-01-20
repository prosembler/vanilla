/**
 */

export enum ReactionUrlCode {
    UP = "Up",
    DOWN = "Down",
}

export interface IReaction {
    urlcode: ReactionUrlCode | string;
    reactionValue: number;
    hasReacted?: boolean;
    class?: string;
    count?: number;
    tagID?: number;
    name?: string;
    url?: string;
    photoUrl?: string;
}
