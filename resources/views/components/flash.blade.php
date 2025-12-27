@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4" role="alert">
        <div class="flex justify-between items-center">
            <div>
                <i class="fas fa-check-circle mr-2"></i>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.parentElement.remove()" class="text-green-700">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
@endif

@if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
        <div class="flex justify-between items-center">
            <div>
                <i class="fas fa-exclamation-circle mr-2"></i>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.parentElement.remove()" class="text-red-700">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
@endif

@if(session('warning'))
    <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-4" role="alert">
        <div class="flex justify-between items-center">
            <div>
                <i class="fas fa-exclamation-triangle mr-2"></i>
                <span class="font-medium">{{ session('warning') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.parentElement.remove()" class="text-yellow-700">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
@endif

@if(session('info'))
    <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-4" role="alert">
        <div class="flex justify-between items-center">
            <div>
                <i class="fas fa-info-circle mr-2"></i>
                <span class="font-medium">{{ session('info') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.parentElement.remove()" class="text-blue-700">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
@endif