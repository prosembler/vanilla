/**
 */

import { categoriesReducer } from "@vanilla/addon-vanilla/categories/categoriesReducer";
import { combineReducers } from "redux";
import { IForumState } from "./state";

export const forumReducer = combineReducers<IForumState>({
    categories: categoriesReducer,
});
