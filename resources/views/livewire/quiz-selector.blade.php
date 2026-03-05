<div>
    <!-- اختيار الكتاب -->
    <div class="form-group">
        <label for="course_id">اختر الكتاب *</label>
        <select 
            wire:model.live="course_id" 
            id="course_id" 
            class="form-control"
            required
        >
            <option value="">-- اختر الكتاب --</option>
            @foreach($courses as $course)
                <option value="{{ $course->id }}">
                    {{ $course->title }} <!-- تم التغيير: title بدل name -->
                </option>
            @endforeach
        </select>
    </div>

    <!-- اختيار الوحدة -->
    @if(count($units) > 0)
        <div class="form-group mt-3">
            <label for="unit_id">اختر الوحدة</label>
            <select 
                wire:model.live="unit_id" 
                id="unit_id" 
                class="form-control"
            >
                <!-- <option value="">-- اختر الوحدة --</option> -->
                @foreach($units as $unit)
                    <option value="{{ $unit->id }}">
                        {{ $unit->title }}  
                    </option>
                @endforeach
            </select>
        </div>
    @endif

    <!-- اختيار الدرس -->
    @if(count($lessons) > 0)
        <div class="form-group mt-3">
            <label for="lesson_id">اختر الدرس</label>
            <select 
                wire:model.live="lesson_id" 
                id="lesson_id" 
                class="form-control"
            >
                <option value="">-- اختر الدرس --</option>
                @foreach($lessons as $lesson)
                    <option value="{{ $lesson->id }}">
                        {{ $lesson->title }} <!-- تم التغيير: title بدل name -->
                    </option>
                @endforeach
            </select>
        </div>
    @endif

    <!-- حقول مخفية لإرسال البيانات مع الفورم -->
    <input type="hidden" name="course_id" value="{{ $course_id }}">
    <input type="hidden" name="unit_id" value="{{ $unit_id }}">
    <input type="hidden" name="lesson_id" value="{{ $lesson_id }}">
</div>