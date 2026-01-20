/**
 * @author Raphaël Bergina <raphael.bergina@vanillaforums.com>
 */
import moment from "moment";

export const formatDateMonth = (date: string | number | Date, format: string = "DD MMM YYYY") =>
    moment(date).format(format);
