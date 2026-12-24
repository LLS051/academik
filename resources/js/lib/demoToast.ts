import { toast } from 'vue-sonner';

const DEMO_NOTICE = 'Acción demostrativa: los cambios no se guardan.';

/**
 * Confirm a prototype action that is not persisted.
 */
export function notifyDemoAction(
    message: string,
    description = DEMO_NOTICE,
): void {
    toast.success(message, { description });
}

/**
 * Inform about a feature that only exists visually in the prototype.
 */
export function notifyDemoInfo(
    message: string,
    description = DEMO_NOTICE,
): void {
    toast.info(message, { description });
}
