interface LocalInterface {}
export interface ExportedInterface extends LocalInterface {
    id: number;
    title?: string;
}
