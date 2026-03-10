{{--
  Reusable course dropdown partial.
  Usage:
    @include('partials.course-select', ['selected' => old('course', $student->course ?? '')])
  Requires: id="inp-course" for JS updatePreview() to work.
--}}
@php $courses = require base_path('app/Data/courses.php'); @endphp
<select name="course" id="inp-course" class="form-control" required onchange="updatePreview ? updatePreview() : null">
    <option value="">— Select Course / Program —</option>
    @foreach($courses as $group => $options)
        <optgroup label="{{ $group }}">
            @foreach($options as $value => $label)
                <option value="{{ $value }}" {{ ($selected ?? '') === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </optgroup>
    @endforeach
</select>
