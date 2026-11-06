import { defineConfig } from 'vite';
export default defineConfig({publicDir:false,base:'/build/rapidcalc/',build:{outDir:'public/build/rapidcalc',emptyOutDir:true,copyPublicDir:false,manifest:'manifest.json',minify:true,cssMinify:true,rollupOptions:{input:['public/assets/css/rapidcalc.css','resources/js/calculators/calculator-ui.js']}}});
