import { defineStore } from "pinia";

export const useUIStore = defineStore("ui",{

state:()=>({

sidebar:false,

dark:false

})

})