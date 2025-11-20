<div x-data="{ open: false }" 
     @open-modal.window="if ($event.detail === 'cargar-evidencia-{{ $actividad->id }}') open = true"
     x-show="open"
     x-cloak
     class="fixed inset-0 z-50 overflow-y-auto"
     style="display: none;">
    
    <!-- Overlay -->
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div x-show="open" 
             @click="open = false"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75"></div>

        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>

        <!-- Modal Panel -->
        <div x-show="open"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
            
            <form action="{{ route('contratista.actividades.evidencia', $actividad) }}" 
                  method="POST" 
                  enctype="multipart/form-data">
                @csrf
                
                <!-- Header -->
                <div class="bg-blue-600 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xl font-bold text-white">
                            <i class="fas fa-file-upload mr-2"></i>
                            {{ $actividad->archivo_evidencia ? 'Actualizar' : 'Cargar' }} Evidencia
                        </h3>
                        <button @click="open = false" type="button" class="text-white hover:text-gray-200">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Información de la Actividad -->
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                    <div class="space-y-2">
                        <div>
                            <span class="text-sm font-semibold text-gray-700">Actividad:</span>
                            <p class="text-gray-900">{{ $actividad->nombre }}</p>
                        </div>
                        <div>
                            <span class="text-sm font-semibold text-gray-700">Contrato:</span>
                            <p class="text-gray-900">{{ $actividad->contrato->nombre }}</p>
                        </div>
                        @if($actividad->descripcion)
                        <div>
                            <span class="text-sm font-semibold text-gray-700">Descripción:</span>
                            <p class="text-gray-700 text-sm">{{ $actividad->descripcion }}</p>
                        </div>
                        @endif
                    </div>
                </div>
                
                <!-- Observaciones del Supervisor (si la actividad fue rechazada) -->
                @if($actividad->estado === 'rechazada' && $actividad->observaciones_supervisor)
                <div class="bg-red-50 border-b-2 border-red-200 px-6 py-4">
                    <div class="flex items-start">
                        <i class="fas fa-exclamation-triangle text-red-500 text-xl mr-3 mt-1"></i>
                        <div class="flex-1">
                            <p class="font-semibold text-red-800 mb-2">Motivo del Rechazo:</p>
                            <p class="text-sm text-red-700">{{ $actividad->observaciones_supervisor }}</p>
                        </div>
                    </div>
                </div>
                @endif
                
                <!-- Body -->
                <div class="px-6 py-6 space-y-6">
                    
                    <!-- Evidencia Actual (si existe) -->
                    @if($actividad->archivo_evidencia)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Evidencia Actual
                        </label>
                        <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-file-alt text-blue-600 text-xl"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-semibold text-gray-900">Archivo cargado</p>
                                    <p class="text-xs text-gray-600">{{ basename($actividad->archivo_evidencia) }}</p>
                                    @if($actividad->fecha_completada)
                                    <p class="text-xs text-gray-500 mt-1">
                                        Cargado el {{ $actividad->fecha_completada->format('d/m/Y H:i') }}
                                    </p>
                                    @endif
                                </div>
                            </div>
                            <a href="{{ route('actividades.evidencia.descargar', $actividad) }}" 
                               class="text-blue-600 hover:text-blue-800 text-lg"
                               title="Descargar archivo actual">
                                <i class="fas fa-download"></i>
                            </a>
                        </div>
                    </div>
                    @endif
                    
                    <!-- Upload Nuevo Archivo -->
                    <div x-data="{ fileName: '', fileSize: '', fileType: '' }">
                        <label for="archivo_evidencia_{{ $actividad->id }}" class="block text-sm font-medium text-gray-700 mb-2">
                            {{ $actividad->archivo_evidencia ? 'Nueva Evidencia' : 'Cargar Evidencia' }} 
                            <span class="text-red-500">*</span>
                        </label>
                        
                        <!-- Drop Zone -->
                        <div class="flex items-center justify-center w-full">
                            <label for="archivo_evidencia_{{ $actividad->id }}" 
                                   class="flex flex-col items-center justify-center w-full h-40 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <i class="fas fa-cloud-upload-alt text-gray-400 text-4xl mb-3"></i>
                                    <p class="mb-2 text-sm text-gray-500">
                                        <span class="font-semibold">Click para cargar</span> o arrastra el archivo
                                    </p>
                                    <p class="text-xs text-gray-500">PDF, DOC, DOCX, JPG, PNG o ZIP (MAX. 20MB)</p>
                                    
                                    <!-- Información del archivo seleccionado -->
                                    <div x-show="fileName" class="mt-4 p-3 bg-white border border-gray-300 rounded-lg">
                                        <div class="flex items-center space-x-3">
                                            <i :class="{
                                                'fas fa-file-pdf text-red-500': fileType.includes('pdf'),
                                                'fas fa-file-word text-blue-500': fileType.includes('doc'),
                                                'fas fa-file-image text-green-500': fileType.includes('image'),
                                                'fas fa-file-archive text-yellow-500': fileType.includes('zip'),
                                                'fas fa-file text-gray-500': !fileType
                                            }" class="text-2xl"></i>
                                            <div>
                                                <p class="text-sm font-semibold text-gray-900" x-text="fileName"></p>
                                                <p class="text-xs text-gray-500" x-text="fileSize"></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <input id="archivo_evidencia_{{ $actividad->id }}" 
                                       name="archivo_evidencia" 
                                       type="file" 
                                       required
                                       accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.zip"
                                       @change="
                                           fileName = $event.target.files[0].name;
                                           fileSize = (($event.target.files[0].size / 1024 / 1024).toFixed(2)) + ' MB';
                                           fileType = $event.target.files[0].type;
                                       "
                                       class="hidden" />
                            </label>
                        </div>
                    </div>
                    
                    <!-- Tipos de Evidencia Aceptados -->
                    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                        <div class="flex items-start">
                            <i class="fas fa-info-circle text-blue-500 mt-0.5 mr-3"></i>
                            <div class="text-sm text-blue-800">
                                <p class="font-semibold mb-2">Documentos aceptados:</p>
                                <ul class="list-disc list-inside space-y-1">
                                    <li><strong>PDF</strong> - Documentos escaneados o informes</li>
                                    <li><strong>DOC/DOCX</strong> - Documentos de Word</li>
                                    <li><strong>JPG/PNG</strong> - Fotografías o capturas</li>
                                    <li><strong>ZIP</strong> - Varios archivos comprimidos</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Información Importante -->
                    <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded">
                        <div class="flex items-start">
                            <i class="fas fa-exclamation-triangle text-yellow-500 mt-0.5 mr-3"></i>
                            <div class="text-sm text-yellow-800">
                                <p class="font-semibold mb-2">Importante:</p>
                                <ul class="list-disc list-inside space-y-1">
                                    <li>La evidencia debe demostrar que completaste la actividad</li>
                                    <li>Asegúrate de que los documentos sean legibles</li>
                                    <li>Una vez cargada, será enviada al supervisor para validación</li>
                                    <li>Recibirás una notificación cuando sea revisada</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Footer -->
                <div class="bg-gray-50 px-6 py-4 flex justify-end space-x-3">
                    <button @click="open = false" 
                            type="button"
                            class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-100 transition font-semibold">
                        Cancelar
                    </button>
                    <button type="submit"
                            class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">
                        <i class="fas fa-upload mr-2"></i>
                        {{ $actividad->archivo_evidencia ? 'Actualizar' : 'Cargar' }} Evidencia
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>