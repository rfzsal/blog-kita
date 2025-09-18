import { parseISO } from 'date-fns';
import { formatInTimeZone, toZonedTime } from 'date-fns-tz';
import { enUS } from 'date-fns/locale';

export const formatDate = (date: Date | string, formatStr: string) => {
    const d = typeof date === 'string' ? parseISO(date.replace(' ', 'T') + 'Z') : date;

    const userTimeZone = Intl.DateTimeFormat().resolvedOptions().timeZone;
    return formatInTimeZone(d, userTimeZone, formatStr, { locale: enUS });
};

export const convertToLocalDate = (date: Date | string) => {
    const userTimeZone = Intl.DateTimeFormat().resolvedOptions().timeZone;
    const d = typeof date === 'string' ? parseISO(date.split('.')[0].replace(' ', 'T') + 'Z') : date;

    return toZonedTime(d, userTimeZone);
};
