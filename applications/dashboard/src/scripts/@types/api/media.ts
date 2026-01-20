/**
 */

export interface IScrapeData {
    embedType: string;
    url: string;
    name?: string;
    body?: string | null;
    photoUrl?: string | null;
    height?: number | null;
    width?: number | null;
    attributes: {
        [key: string]: any;
    };
}
