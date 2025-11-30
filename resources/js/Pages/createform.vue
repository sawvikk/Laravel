<script setup>

import { Head, useForm } from '@inertiajs/vue3';
const form = useForm({
    name: '',
    description: ''
})

const submitform = () =>{
    // console.log("Hello Submitted ");
    form.post(route('item.store'),{
        onSuccess:()=>{
            console.log('Form submitted successfully !')
        },
        onError:(errors) =>{
            console.log('Form is not submitted . The error is stated as : ',errors)
        }
    })
}

</script>

<template>
    <Head title="Sawvik createform"/>
<div>
    <form @submit.prevent="submitform">
        <div>
            <label for="nam">Name : </label>
            <input type="text" v-model="form.name" id="nam"><br/><br/><br/>
        <div v-if="form.errors.name">{{ form.errors.name }}</div>
        </div>
        <div>
            <label for="des">Description : </label>
            <input type="text" v-model="form.description" id="des"><br/><br/><br/>
            <div v-if="form.errors.description">{{form.errors.description  }}</div>
        </div>

        <button type="submit" :disabled="form.processing">Create Item</button>
    </form>
</div>
</template>