<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-8">
    <div class="space-y-4">
        <!-- Primary button (default) -->
        <x-alert style="bg-blue-100 text-blue-800 p-4 rounded">
            This is my Alert Component.</x-alert>
            <h1 style="text-align:center;">My Button Components</h1>
        <div style="text-align:center;">
            <x-button style="background: red;">Custom Styled Button</x-button>
                <x-button style="background: blue;">Cancel</x-button>
            <x-button style="background: green;" >Go to Home</x-button>
        </div>

       <!-- Secondary button -->
        <div class="flex justify-center">
            <x-button variant="secondary">
                Cancel
            </x-button>
        </div>
 <h1 class="text-center mb-4">My Card Components</h1>

        <!-- Updated Cards Container -->
        <div class="container">
            <div class="row justify-content-center align-items-center g-4">
                <div class="w-full sm:w-1/2 lg:w-1/3 flex justify-center p-4">
    <x-card
    image="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=200&h=200&fit=crop"
    title="Frontend Developer"
    name="Ariana Cruz"
    phone="+63 912 345 6789"
    email="ariana@example.com"
/>
</div>


            </div>
        </div>


</div>

</body>
</html>
