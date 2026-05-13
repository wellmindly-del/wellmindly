<div class="tab-pane fade" id="professional-info" role="tabpanel" aria-labelledby="nav-professional-info-tab">
       
    <div class="row">
    <div class="col-sm-4">
        <!-- Specialization -->
        <label class="form-label" for="specialization">Specialization / Expertise : </label>
        <select name="specialization" class="specialization-control form-control" id="specialization" required>
            <option value="">-- Select Specialization --</option>
            <option value="depression" {{ old('specialization') == 'depression' ? 'selected' : '' }}>Depression</option>
            <option value="anxiety" {{ old('specialization') == 'anxiety' ? 'selected' : '' }}>Anxiety</option>
            <option value="marriage_counseling" {{ old('specialization') == 'marriage_counseling' ? 'selected' : '' }}>Marriage Counseling</option>
            <option value="trauma" {{ old('specialization') == 'trauma' ? 'selected' : '' }}>Trauma</option>
            <option value="child_therapy" {{ old('specialization') == 'child_therapy' ? 'selected' : '' }}>Child Therapy</option>
        </select>
    </div>

    <div class="col-sm-4">
        <!-- Degrees & Qualifications -->
        <label class="form-label" for="qualification">Degrees & Qualifications : </label>
        <select id="qualification" name="qualification" class="form-control">
            <option value="">-- Select Qualification --</option>
            <option value="ma_psychology" {{ old('qualification') == 'ma_psychology' ? 'selected' : '' }}>MA Psychology</option>
            <option value="phd" {{ old('qualification') == 'phd' ? 'selected' : '' }}>PhD</option>
        </select>
    </div>

    <div class="col-sm-4">
        <!-- License -->
        <label class="form-label" for="reg_no">License/Registration Number : </label>
        <input type="text" name="reg_no" id="reg_no" class="form-control" value="{{ old('reg_no') }}">
    </div>

    <div class="col-sm-4">
        <!-- Experience -->
        <label class="form-label" for="experience">Years of Experience : </label>
        <input type="number" name="experience" class="form-control" id="experience" value="{{ old('experience') }}">
    </div>

    <div class="col-sm-4">
        <!-- Languages -->
        <label class="form-label" for="language">Languages Spoken : </label><br>
        <label><input type="checkbox" name="language[]" value="English" {{ in_array('English', old('language', [])) ? 'checked' : '' }}> English</label>&nbsp;
        <label><input type="checkbox" name="language[]" value="Hindi" {{ in_array('Hindi', old('language', [])) ? 'checked' : '' }}> Hindi</label>&nbsp;
        <label><input type="checkbox" name="language[]" value="Regional" {{ in_array('Regional', old('language', [])) ? 'checked' : '' }}> Regional</label>
    </div>




        <div class="col-sm-12 mt-3">
        <button class="btn btn-primary float-end" onclick="document.getElementById('session-info-tab').click()">Next</button>
        </div>
    </div>
</div>