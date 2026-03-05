<script setup>
import { computed } from 'vue';
import { useForm, Link } from '@inertiajs/vue3';
import { CalendarDate } from '@internationalized/date';
import {
    Plus,
    X,
    Calendar as CalendarIcon,
    ChevronDown,
    Loader2,
} from 'lucide-vue-next';

// shadcn-vue components
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Textarea } from '@/components/ui/textarea';
import { Label } from '@/components/ui/label';
import { Badge } from '@/components/ui/badge';
import { Calendar } from '@/components/ui/calendar';
import {
    Popover,
    PopoverContent,
    PopoverTrigger,
} from '@/components/ui/popover';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';

const form = useForm({
    title: '',
    description: '',
    priority: 'medium',
    status: 'pending',
    due_date: '',
});

const formatDisplayDate = (dateString) => {
    if (!dateString) return 'Set date';
    const [y, m, d] = dateString.split('-').map(Number);
    return new Intl.DateTimeFormat('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
    }).format(new Date(y, m - 1, d));
};

// Bridge: CalendarDate (reka-ui DateValue) <-> YYYY-MM-DD string
const calendarValue = computed({
    get() {
        if (!form.due_date) return undefined;
        const [y, m, d] = form.due_date.split('-').map(Number);
        return new CalendarDate(y, m, d);
    },
    set(val) {
        if (val) {
            const m = String(val.month).padStart(2, '0');
            const d = String(val.day).padStart(2, '0');
            form.due_date = `${val.year}-${m}-${d}`;
        } else {
            form.due_date = '';
        }
    },
});

const submit = () => {
    form.post('/todos');
};

const priorityLabels = {
    low: { label: 'Low', variant: 'secondary' },
    medium: { label: 'Medium', variant: 'outline' },
    high: { label: 'High', variant: 'destructive' },
};

const statusLabels = {
    pending: 'To Do',
    in_progress: 'In Progress',
    completed: 'Done',
};
</script>

<template>
    <div
        class="flex min-h-screen items-center justify-center bg-background p-4 sm:p-8"
    >
        <div class="relative w-full max-w-2xl">
            <div
                class="absolute -inset-4 bg-gradient-to-tr from-primary/10 via-transparent to-primary/5 opacity-50 blur-3xl"
            />

            <Card
                class="relative border-border/50 bg-card/50 shadow-2xl backdrop-blur-xl"
            >
                <CardHeader
                    class="flex flex-row items-center justify-between space-y-0 border-b pb-4"
                >
                    <div class="flex items-center gap-3">
                        <div
                            class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary/10 text-primary ring-1 ring-primary/20"
                        >
                            <Plus class="h-4 w-4" />
                        </div>
                        <CardTitle class="text-base font-medium tracking-tight"
                            >Create New Issue</CardTitle
                        >
                    </div>
                    <Button
                        variant="ghost"
                        size="icon"
                        asChild
                        class="h-8 w-8 rounded-full"
                    >
                        <Link href="/dashboard">
                            <X class="h-4 w-4 text-muted-foreground" />
                        </Link>
                    </Button>
                </CardHeader>

                <form @submit.prevent="submit">
                    <CardContent class="grid gap-6 pt-6">
                        <div class="space-y-4">
                            <div class="space-y-1">
                                <Input
                                    v-model="form.title"
                                    placeholder="Task title"
                                    class="h-auto border-none bg-transparent p-0 text-xl font-semibold tracking-tight placeholder:text-muted-foreground/40 focus-visible:ring-0"
                                    autofocus
                                />
                                <p
                                    v-if="form.errors.title"
                                    class="text-[11px] font-medium text-destructive"
                                >
                                    {{ form.errors.title }}
                                </p>
                            </div>

                            <div class="space-y-1">
                                <Textarea
                                    v-model="form.description"
                                    placeholder="Add description..."
                                    class="min-h-[120px] resize-none border-none bg-transparent p-0 text-sm leading-relaxed placeholder:text-muted-foreground/40 focus-visible:ring-0"
                                />
                                <p
                                    v-if="form.errors.description"
                                    class="text-[11px] font-medium text-destructive"
                                >
                                    {{ form.errors.description }}
                                </p>
                            </div>
                        </div>

                        <div
                            class="grid grid-cols-1 gap-3 rounded-xl border border-border/40 bg-muted/20 p-3 sm:grid-cols-3"
                        >
                            <div class="space-y-1.5">
                                <Label
                                    class="text-[10px] tracking-widest text-muted-foreground/70 uppercase"
                                    >Priority</Label
                                >
                                <DropdownMenu>
                                    <DropdownMenuTrigger as-child>
                                        <Button
                                            variant="secondary"
                                            size="sm"
                                            class="w-full justify-between bg-background/50 font-normal shadow-sm transition-all hover:bg-background"
                                        >
                                            <Badge
                                                :variant="
                                                    priorityLabels[
                                                        form.priority
                                                    ].variant
                                                "
                                                class="h-5 px-1.5 text-[10px] capitalize"
                                            >
                                                {{
                                                    priorityLabels[
                                                        form.priority
                                                    ].label
                                                }}
                                            </Badge>
                                            <ChevronDown
                                                class="h-3 w-3 opacity-40"
                                            />
                                        </Button>
                                    </DropdownMenuTrigger>
                                    <DropdownMenuContent
                                        align="start"
                                        class="min-w-[140px]"
                                    >
                                        <DropdownMenuItem
                                            @click="form.priority = 'low'"
                                            >Low</DropdownMenuItem
                                        >
                                        <DropdownMenuItem
                                            @click="form.priority = 'medium'"
                                            >Medium</DropdownMenuItem
                                        >
                                        <DropdownMenuItem
                                            @click="form.priority = 'high'"
                                            >High</DropdownMenuItem
                                        >
                                    </DropdownMenuContent>
                                </DropdownMenu>
                            </div>

                            <div class="space-y-1.5">
                                <Label
                                    class="text-[10px] tracking-widest text-muted-foreground/70 uppercase"
                                    >Status</Label
                                >
                                <DropdownMenu>
                                    <DropdownMenuTrigger as-child>
                                        <Button
                                            variant="secondary"
                                            size="sm"
                                            class="w-full justify-between bg-background/50 px-3 font-normal shadow-sm transition-all hover:bg-background"
                                        >
                                            <span class="text-xs">{{
                                                statusLabels[form.status]
                                            }}</span>
                                            <ChevronDown
                                                class="h-3 w-3 opacity-40"
                                            />
                                        </Button>
                                    </DropdownMenuTrigger>
                                    <DropdownMenuContent
                                        align="start"
                                        class="min-w-[140px]"
                                    >
                                        <DropdownMenuItem
                                            @click="form.status = 'pending'"
                                            >To Do</DropdownMenuItem
                                        >
                                        <DropdownMenuItem
                                            @click="form.status = 'in_progress'"
                                            >In Progress</DropdownMenuItem
                                        >
                                        <DropdownMenuItem
                                            @click="form.status = 'completed'"
                                            >Done</DropdownMenuItem
                                        >
                                    </DropdownMenuContent>
                                </DropdownMenu>
                            </div>

                            <div class="space-y-1.5">
                                <Label
                                    class="text-[10px] tracking-widest text-muted-foreground/70 uppercase"
                                    >Due Date</Label
                                >
                                <Popover>
                                    <PopoverTrigger as-child>
                                        <Button
                                            variant="secondary"
                                            size="sm"
                                            :class="[
                                                'w-full justify-start bg-background/50 px-3 text-left font-normal shadow-sm transition-all hover:bg-background',
                                                !form.due_date &&
                                                    'text-muted-foreground',
                                            ]"
                                        >
                                            <CalendarIcon
                                                class="mr-2 h-3.5 w-3.5 opacity-40"
                                            />
                                            <span class="text-xs">{{
                                                formatDisplayDate(form.due_date)
                                            }}</span>
                                        </Button>
                                    </PopoverTrigger>
                                    <PopoverContent
                                        class="w-auto p-0"
                                        align="end"
                                    >
                                        <Calendar
                                            v-model="calendarValue"
                                            initial-focus
                                        />
                                    </PopoverContent>
                                </Popover>
                                <p
                                    v-if="form.errors.due_date"
                                    class="text-[11px] font-medium text-destructive"
                                >
                                    {{ form.errors.due_date }}
                                </p>
                            </div>
                        </div>
                    </CardContent>

                    <div
                        class="flex items-center justify-end gap-3 border-t bg-muted/5 px-6 py-4"
                    >
                        <Button
                            variant="ghost"
                            size="sm"
                            asChild
                            class="text-muted-foreground hover:text-foreground"
                        >
                            <Link href="/dashboard">Cancel</Link>
                        </Button>
                        <Button
                            type="submit"
                            size="sm"
                            :disabled="form.processing"
                            class="min-w-[110px] bg-foreground text-background shadow-lg hover:bg-foreground/90 dark:bg-primary dark:text-primary-foreground"
                        >
                            <Loader2
                                v-if="form.processing"
                                class="mr-2 h-3 w-3 animate-spin"
                            />
                            <span>Create Issue</span>
                        </Button>
                    </div>
                </form>
            </Card>
        </div>
    </div>
</template>
