declare module '*.vue' {
    import type { DefineComponent } from 'vue';
    const component: DefineComponent;
    export default component;
}

// Vue 3 <script setup> compiler macros — available globally, no import needed
declare global {
    function defineOptions(options?: Record<string, unknown>): void
    function defineProps<T = Record<string, unknown>>(): T
    function defineEmits<T = Record<string, unknown>>(): T
    function defineExpose(exposed?: Record<string, unknown>): void
}
