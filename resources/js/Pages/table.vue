<template>
    <Head title="table"/>
    <h1>
        Sawvik Kar Dipto
    </h1>
    <div>
        <table>
            <thead>
                <tr>
                    <th>Value</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="(item, index) in props.items" :key="index" :class="getRowClass(index)" >
                    <td>{{ item }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</template>

<script setup>
import { Head } from '@inertiajs/vue3';
const props = defineProps({
    items:Array
})

const getRowClass = (index) =>{
    return index%3==0?'bg-blue-100 hover:bg-blue-300':index%3==1?'bg-green-100 hover:bg-green-300':'bg-red-100 hover:bg-red-200';
};

</script>