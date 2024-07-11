        <div>
            @if ($errors->any())
                <div {{ $attributes->class(['alert alert-error rounded-md']) }} >
                    <x-mary-icon :name="$icon" class="w-8 h-8" />

                    <div>
                        @if($title)
                            <div class="font-bold text-lg">{{ $title }}</div>
                        @endif

                        @if($description)
                            <div class="text-sm">{{ $description }}</div>
                        @endif

                        <div @class(["mt-5" => $title || $description])>
                            <ul class="list-disc ml-5">
                               @foreach ($errors->all() as $error)
                                   <li>{{ $error }}</li>
                               @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif
    </div>