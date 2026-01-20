/**
 */

import { ICategoriesState } from "@vanilla/addon-vanilla/categories/categoriesReducer";

export interface IForumState {
    categories: ICategoriesState;
}

export interface IForumStoreState {
    forum: IForumState;
}
