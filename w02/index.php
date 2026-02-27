<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="//unpkg.com/alpinejs" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <div class="bg-sky-100">
        <h1 class="text-6xl text-lime-700">web tech week 02</h1>
    </div>
    <div x-data="{gunplas : [
    {name : 'Infinite Justice Gundam'},
    {name : 'V Gundam Ver.KA'},
    {name : 'Wing Gundam Ver.KA'},
    ]}">
        <template x-for="gunpla in gunplas">
            <div>
                <h1 x-text="gunpla.name"></h1>
            </div>
        </template>
    </div>
</body>
</html>