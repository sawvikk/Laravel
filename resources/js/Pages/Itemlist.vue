<template>

    <Head title="Sawvik Itemlist" />
    <table>
        <thead>
            <th>Name</th>
            <th>Description</th>
        </thead>
        <tr v-for="(thing, index) in props.things" :key="index">
            <td>{{ thing.name }}</td>
            <td>{{ thing.description }}</td>
            <td>
                <Link :href="route('item.edit', thing.id)">Update</Link>
            </td>
            <td>
                <button @click="deleteClick(thing.id)">
                    Delete
                </button>Delete
            </td>
        </tr>
    </table>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    things: Array
});

const form = useForm({});

const deleteClick = (id) =>{
    if(confirm('Are you sure you want to delete it ? ')) form.delete(route('item.destroy',id));
}

</script>