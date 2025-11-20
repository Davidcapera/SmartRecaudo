@if(session('success'))
<div x-data="{ show: true }" 
     x-show="show" 
     x-init="setTimeout(() => show = false, 5000)"
     x-transition
     class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg flex items-center justify-between">
    <div class="flex items-center">
        <i class="fas fa-check-circle text-xl mr-3"></i>
        <span>{{ session('success') }}</span>
    </div>
    <button @click="show = false" class="text-green-700 hover:text-green-900">
        <i class="fas fa-times"></i>
    </button>
</div>
@endif

@if(session('error'))
<div x-data="{ show: true }" 
     x-show="show" 
     x-init="setTimeout(() => show = false, 7000)"
     x-transition
     class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg flex items-center justify-between">
    <div class="flex items-center">
        <i class="fas fa-exclamation-circle text-xl mr-3"></i>
        <span>{{ session('error') }}</span>
    </div>
    <button @click="show = false" class="text-red-700 hover:text-red-900">
        <i class="fas fa-times"></i>
    </button>
</div>
@endif

@if(session('info'))
<div x-data="{ show: true }" 
     x-show="show" 
     x-init="setTimeout(() => show = false, 5000)"
     x-transition
     class="mb-4 p-4 bg-blue-100 border border-blue-400 text-blue-700 rounded-lg flex items-center justify-between">
    <div class="flex items-center">
        <i class="fas fa-info-circle text-xl mr-3"></i>
        <span>{{ session('info') }}</span>
    </div>
    <button @click="show = false" class="text-blue-700 hover:text-blue-900">
        <i class="fas fa-times"></i>
    </button>
</div>
@endif

@if(session('warning'))
<div x-data="{ show: true }" 
     x-show="show" 
     x-init="setTimeout(() => show = false, 5000)"
     x-transition
     class="mb-4 p-4 bg-yellow-100 border border-yellow-400 text-yellow-700 rounded-lg flex items-center justify-between">
    <div class="flex items-center">
        <i class="fas fa-exclamation-triangle text-xl mr-3"></i>
        <span>{{ session('warning') }}</span>
    </div>
    <button @click="show = false" class="text-yellow-700 hover:text-yellow-900">
        <i class="fas fa-times"></i>
    </button>
</div>
@endif

@if($errors->any())
<div x-data="{ show: true }" 
     x-show="show"
     x-transition
     class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
    <div class="flex items-start justify-between">
        <div class="flex items-start flex-1">
            <i class="fas fa-exclamation-circle text-xl mr-3 mt-0.5"></i>
            <div class="flex-1">
                <p class="font-semibold mb-2">Por favor corrige los siguientes errores:</p>
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        <button @click="show = false" class="text-red-700 hover:text-red-900 ml-4">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>
@endif