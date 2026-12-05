<template>
    <div class="flex items-center justify-center
            size-11 rounded-lg shrink-0" :style="styles">
        <slot />
    </div>
</template>

<script setup>
const props = defineProps({
    color: {
        type: String,
        /* default: 'blue' */
    }
});

const styles = {
    backgroundColor: `var(--icon-${props.color}-soft)`,
    color: `var(--icon-${props.color}-solid)`
};
</script>
