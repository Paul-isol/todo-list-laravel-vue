<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { Link } from '@inertiajs/vue3';
import {
    Check,
    Clock,
    Folder,
    MoreHorizontal,
    Calendar,
} from 'lucide-vue-next';

defineProps<{
    todos: any[];
}>();
</script>

<template>
    <div class="min-h-screen bg-background p-4 font-sans md:p-8">
        <div class="mx-auto max-w-5xl space-y-8">
            <!-- Header Section -->
            <div
                class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center"
            >
                <div>
                    <h1
                        class="text-3xl font-bold tracking-tight text-foreground"
                    >
                        Tasks
                    </h1>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Manage your workflow and track productivity.
                    </p>
                </div>
                <Link href="/todos/create">
                    <Button>
                        <span class="mr-2">+</span>
                        New Task
                    </Button>
                </Link>
            </div>

            <!-- Task List Container -->
            <Card class="border shadow-sm">
                <CardContent class="p-0">
                    <!-- Empty State -->
                    <div
                        v-if="!todos || todos.length === 0"
                        class="flex flex-col items-center justify-center p-16 text-center"
                    >
                        <div
                            class="mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-muted"
                        >
                            <Check class="h-8 w-8 text-muted-foreground" />
                        </div>
                        <h3 class="mb-1 text-lg font-semibold text-foreground">
                            No tasks found
                        </h3>
                        <p class="text-sm text-muted-foreground">
                            Get started by creating a new task.
                        </p>
                    </div>

                    <!-- List View -->
                    <div v-else class="divide-y">
                        <div
                            v-for="todo in todos"
                            :key="todo.id"
                            class="group relative flex items-center justify-between gap-4 p-4 transition-colors hover:bg-muted/50"
                        >
                            <div class="flex min-w-0 flex-1 items-start gap-4">
                                <!-- Status/Checkbox -->
                                <button
                                    class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-input bg-background transition-colors hover:border-primary data-[state=checked]:bg-primary data-[state=checked]:text-primary-foreground"
                                >
                                    <Check
                                        class="h-3 w-3 opacity-0 group-hover:opacity-100"
                                    />
                                </button>

                                <div class="min-w-0 flex-1 space-y-1">
                                    <p
                                        class="truncate text-sm leading-none font-medium text-foreground transition-colors group-hover:text-primary"
                                    >
                                        {{ todo.title }}
                                    </p>

                                    <!-- Meta -->
                                    <div
                                        class="flex flex-wrap items-center gap-x-3 gap-y-2 text-[13px] text-muted-foreground"
                                    >
                                        <!-- Project / Sub-title -->
                                        <div
                                            v-if="todo.project"
                                            class="flex items-center gap-1.5"
                                        >
                                            <Folder class="h-3.5 w-3.5" />
                                            <span>{{ todo.project.name }}</span>
                                        </div>

                                        <div
                                            v-if="todo.due_date"
                                            class="flex items-center gap-1.5"
                                        >
                                            <Calendar class="h-3.5 w-3.5" />
                                            <span>{{ todo.due_date }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Side (Badges & Actions) -->
                            <div class="flex shrink-0 items-center gap-3">
                                <!-- Priority -->
                                <Badge
                                    variant="outline"
                                    class="text-[11px] font-medium capitalize"
                                    :class="{
                                        'border-red-200 bg-red-50 text-red-700 dark:border-red-900/50 dark:bg-red-900/20 dark:text-red-400':
                                            todo.priority === 'high',
                                        'border-orange-200 bg-orange-50 text-orange-700 dark:border-orange-900/50 dark:bg-orange-900/20 dark:text-orange-400':
                                            todo.priority === 'medium',
                                        'border-slate-200 bg-slate-50 text-slate-700 dark:border-slate-800 dark:bg-slate-800/50 dark:text-slate-400':
                                            todo.priority === 'low',
                                    }"
                                >
                                    <!-- Optional visual dot for priority -->
                                    <div
                                        class="mr-1.5 h-1.5 w-1.5 rounded-full"
                                        :class="{
                                            'bg-red-500':
                                                todo.priority === 'high',
                                            'bg-orange-500':
                                                todo.priority === 'medium',
                                            'bg-slate-500':
                                                todo.priority === 'low',
                                        }"
                                    />
                                    {{ todo.priority }}
                                </Badge>

                                <!-- Status -->
                                <Badge
                                    variant="secondary"
                                    class="text-[11px] capitalize"
                                >
                                    {{ todo.status.replace('_', ' ') }}
                                </Badge>

                                <!-- User Avatar (Optional, placeholder if real image needed) -->
                                <div
                                    v-if="todo.user"
                                    class="hidden h-6 w-6 items-center justify-center rounded-full bg-secondary text-[10px] font-medium text-secondary-foreground sm:flex"
                                    :title="todo.user.name"
                                >
                                    {{ todo.user.name.charAt(0).toUpperCase() }}
                                </div>

                                <!-- Actions Menu -->
                                <DropdownMenu>
                                    <DropdownMenuTrigger asChild>
                                        <Button
                                            variant="ghost"
                                            size="icon"
                                            class="h-8 w-8 text-muted-foreground opacity-0 transition-opacity group-hover:opacity-100"
                                        >
                                            <span class="sr-only"
                                                >Open menu</span
                                            >
                                            <MoreHorizontal class="h-4 w-4" />
                                        </Button>
                                    </DropdownMenuTrigger>
                                    <DropdownMenuContent
                                        align="end"
                                        class="w-[160px]"
                                    >
                                        <DropdownMenuLabel
                                            >Actions</DropdownMenuLabel
                                        >
                                        <DropdownMenuItem
                                            >Edit task</DropdownMenuItem
                                        >
                                        <DropdownMenuItem
                                            >Change status</DropdownMenuItem
                                        >
                                        <DropdownMenuSeparator />
                                        <DropdownMenuItem
                                            class="text-destructive"
                                            >Delete</DropdownMenuItem
                                        >
                                    </DropdownMenuContent>
                                </DropdownMenu>
                            </div>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </div>
</template>
