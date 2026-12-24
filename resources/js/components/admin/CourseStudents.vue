<script setup lang="ts">
import { router, useForm } from '@inertiajs/vue3';
import { UserPlus, Users, X } from '@lucide/vue';
import { ref } from 'vue';
import InputError from '@/components/InputError.vue';
import DemoAvatar from '@/components/navigation/DemoAvatar.vue';
import EmptyState from '@/components/shared/EmptyState.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import {
    destroy as removeEnrollment,
    store as storeEnrollment,
} from '@/routes/admin/courses/students';
import type { DemoCourse, EnrolledStudent } from '@/types';

const props = defineProps<{
    course: DemoCourse;
    students: EnrolledStudent[];
    availableStudents: EnrolledStudent[];
}>();

const form = useForm({ student: '' });
const studentToRemove = ref<EnrolledStudent | null>(null);

function addStudent(): void {
    form.submit(storeEnrollment(props.course.slug), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
}

function removeStudent(student: EnrolledStudent): void {
    router.visit(
        removeEnrollment({ course: props.course.slug, student: student.id }),
        {
            preserveScroll: true,
            onFinish: () => {
                studentToRemove.value = null;
            },
        },
    );
}
</script>

<template>
    <section class="space-y-3">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="text-base font-semibold text-foreground">
                    Alumnos con acceso
                </h2>
                <p class="text-sm text-muted-foreground">
                    Solo ellos pueden ver este curso y sus documentos.
                </p>
            </div>
            <form
                v-if="availableStudents.length > 0"
                class="flex w-full flex-wrap gap-2 sm:w-auto"
                @submit.prevent="addStudent"
            >
                <div class="min-w-0 flex-1 sm:w-72 sm:flex-none">
                    <Select v-model="form.student">
                        <SelectTrigger
                            class="w-full"
                            aria-label="Alumno para agregar"
                        >
                            <SelectValue placeholder="Elegí un alumno" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem
                                v-for="student in availableStudents"
                                :key="student.id"
                                :value="String(student.id)"
                            >
                                {{ student.name }} · {{ student.email }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                    <InputError :message="form.errors.student" />
                </div>
                <Button
                    type="submit"
                    :disabled="form.student === '' || form.processing"
                >
                    <UserPlus />
                    Agregar
                </Button>
            </form>
        </div>

        <ul
            v-if="students.length > 0"
            class="divide-y rounded-xl border bg-card shadow-xs"
        >
            <li
                v-for="student in students"
                :key="student.id"
                class="flex items-center gap-3 px-4 py-3"
            >
                <DemoAvatar :name="student.name" class="size-9" />
                <div class="min-w-0 flex-1">
                    <p class="font-medium text-foreground">
                        {{ student.name }}
                    </p>
                    <p class="truncate text-xs text-muted-foreground">
                        {{ student.email }}
                    </p>
                </div>
                <Button
                    variant="ghost"
                    size="sm"
                    :aria-label="`Quitar a ${student.name}`"
                    @click="studentToRemove = student"
                >
                    <X />
                    Quitar
                </Button>
            </li>
        </ul>
        <div v-else class="rounded-xl border bg-card">
            <EmptyState
                :icon="Users"
                title="Nadie tiene acceso todavía"
                description="Agregá alumnos para que vean este curso y sus documentos."
            />
        </div>

        <Dialog
            :open="studentToRemove !== null"
            @update:open="studentToRemove = $event ? studentToRemove : null"
        >
            <DialogContent v-if="studentToRemove">
                <DialogHeader>
                    <DialogTitle
                        >¿Quitar a {{ studentToRemove.name }}?</DialogTitle
                    >
                    <DialogDescription>
                        Dejará de ver {{ course.name }} y sus documentos.
                    </DialogDescription>
                </DialogHeader>
                <DialogFooter class="gap-2">
                    <Button variant="outline" @click="studentToRemove = null">
                        Cancelar
                    </Button>
                    <Button
                        variant="destructive"
                        @click="removeStudent(studentToRemove)"
                    >
                        Quitar del curso
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </section>
</template>
