<!DOCTYPE html>
<html class="light" lang="en">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title><?= $title ?? 'NewsPortal' ?></title>

<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

<script>
tailwind.config = {
    darkMode: "class",
    theme: {
        extend: {
            colors: {
                "primary": "#197fe6",
                "background-light": "#f6f7f8",
                "background-dark": "#111921",
            },
            fontFamily: {
                "display": ["Newsreader", "serif"]
            },
        },
    },
}
</script>

<style>
body {font-family:'Newsreader',serif;}
.sticky-nav{position:sticky;top:0;z-index:50;}
.line-clamp-2{-webkit-line-clamp:2;display:-webkit-box;-webkit-box-orient:vertical;overflow:hidden;}
.line-clamp-3{-webkit-line-clamp:3;display:-webkit-box;-webkit-box-orient:vertical;overflow:hidden;}
</style>
</head>

<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100">
<div class="relative flex min-h-screen w-full flex-col">

<!-- HEADER NAV -->
<header class="sticky-nav bg-white dark:bg-background-dark border-b border-slate-200 dark:border-slate-800 shadow-sm">
<div class="max-w-[1200px] mx-auto px-4 lg:px-10 flex items-center justify-between h-16 md:h-20">

<a class="flex items-center gap-3" href="/">
<h1 class="text-2xl font-bold">NewsPortal</h1>
</a>

<nav class="hidden lg:flex items-center gap-6">
<a class="text-primary font-bold text-sm uppercase" href="/">Home</a>
<a class="text-slate-600 dark:text-slate-300 text-sm uppercase" href="#">Politics</a>
<a class="text-slate-600 dark:text-slate-300 text-sm uppercase" href="#">Tech</a>
<a class="text-slate-600 dark:text-slate-300 text-sm uppercase" href="#">Sports</a>
</nav>

</div>
</header>

<main class="flex-grow max-w-[1200px] mx-auto px-4 lg:px-10 py-8">
