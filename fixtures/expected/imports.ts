import { defaultStatus, type Status } from './status';
import type { Status as UserStatus } from './user';

type LocalStatus = Status;
export type ExportedStatus = UserStatus;

const localDefault: Status = defaultStatus;
export const exportedDefault: typeof defaultStatus = defaultStatus;
