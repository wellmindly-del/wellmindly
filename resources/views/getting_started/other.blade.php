<div class="tab-pane fade" id="session-info" role="tabpanel" aria-labelledby="nav-session-info-tab">
      <div class="row">
            <div class="col-sm-4">
            <!-- Mode of Session -->
            <label class="form-label" for="mode_session">Mode of Session : </label>
            <select id="mode_session" name="mode_session" class="form-control">
                <option value="">-- Select Mode --</option>
                <option value="online" {{ old('mode_session') == 'online' ? 'selected' : '' }}>Online</option>
                <option value="in_person" {{ old('mode_session') == 'in_person' ? 'selected' : '' }}>In-person</option>
                <option value="both" {{ old('mode_session') == 'both' ? 'selected' : '' }}>Both</option>
            </select>
        </div>

        <div class="col-sm-4">
            <!-- Session Duration -->
            <label class="form-label" for="session_duration">Session Duration : </label>
            <select id="session_duration" name="session_duration" class="form-control">
                <option value="">-- Select Duration --</option>
                <option value="30" {{ old('session_duration') == '30' ? 'selected' : '' }}>30 Minutes</option>
                <option value="45" {{ old('session_duration') == '45' ? 'selected' : '' }}>45 Minutes</option>
                <option value="60" {{ old('session_duration') == '60' ? 'selected' : '' }}>60 Minutes</option>
            </select>
        </div>

        <div class="col-sm-4">
            <!-- Availability -->
            <label class="form-label" for="availability">Availability Schedule : </label>
            <input type="text" name="availability" id="availability" class="form-control" placeholder="e.g. Mon-Fri, 10am-5pm" value="{{ old('availability') }}">
        </div>

        <div class="col-sm-4">
            <!-- Consultation Fee -->
            <label class="form-label" for="fee">Consultation Fee (per session/hour) : </label>
            <input type="number" name="fee" id="fee" class="form-control" value="{{ old('fee') }}">
        </div>

        <div class="col-sm-4">
            <!-- Free First Session -->
            <label class="form-label" for="free_session">Free First Session? : </label>
            <select id="free_session" name="free_session" class="form-control">
                <option value="">-- Select Option --</option>
                <option value="yes" {{ old('free_session') == 'yes' ? 'selected' : '' }}>Yes</option>
                <option value="no" {{ old('free_session') == 'no' ? 'selected' : '' }}>No</option>
            </select>
        </div>
        <div class="col-sm-12">
             <button  class="btn btn-primary float-end" onclick="document.getElementById('additional-info-tab').click()">Next</button> 
            </div>
     </div>
</div>

<div class="tab-pane fade" id="additional-info" role="tabpanel" aria-labelledby="nav-additional-info-tab">
       <div class="row">
         <div class="col-sm-6">
            <!-- Short Bio -->
            <label class="form-label" for="bio">Short Bio / About Me : </label>
            <textarea name="bio" id="bio" class="form-control" rows="3" placeholder="Write a short bio...">{{ old('bio') }}</textarea>
        </div>

        <div class="col-sm-6">
            <!-- Approach / Therapy Style -->
            <label class="form-label" for="therapy_style">Approach / Therapy Style : </label>
            <select id="therapy_style" name="therapy_style" class="form-control">
                <option value="">-- Select Therapy Style --</option>
                <option value="cbt" {{ old('therapy_style') == 'cbt' ? 'selected' : '' }}>Cognitive Behavioral Therapy (CBT)</option>
                <option value="dbt" {{ old('therapy_style') == 'dbt' ? 'selected' : '' }}>Dialectical Behavioral Therapy (DBT)</option>
                <option value="psychoanalysis" {{ old('therapy_style') == 'psychoanalysis' ? 'selected' : '' }}>Psychoanalysis</option>
                <option value="gestalt" {{ old('therapy_style') == 'gestalt' ? 'selected' : '' }}>Gestalt Therapy</option>
                <option value="humanistic" {{ old('therapy_style') == 'humanistic' ? 'selected' : '' }}>Humanistic</option>
            </select>
        </div>

        <div class="col-sm-6">
            <!-- Achievements / Awards -->
            <label class="form-label" for="achievements">Achievements / Awards : </label>
            <textarea name="achievements" id="achievements" class="form-control" rows="3" placeholder="List your achievements...">{{ old('achievements') }}</textarea>
        </div>

        <div class="col-sm-6">
            <!-- Upload Certificates -->
            <label class="form-label" for="certificates">Upload Certificates / Documents (PDF/JPG) : </label>
            <input type="file" name="certificates[]" id="certificates" class="form-control" accept=".pdf,.jpg,.jpeg,.png" multiple>
        </div>

        <div class="col-sm-4">
            <!-- LinkedIn -->
            <label class="form-label" for="linkedin">LinkedIn : </label>
            <input type="url" name="linkedin" id="linkedin" class="form-control" placeholder="https://linkedin.com/in/username" value="{{ old('linkedin') }}">
        </div>

        <div class="col-sm-4">
            <!-- Instagram -->
            <label class="form-label" for="instagram">Instagram : </label>
            <input type="url" name="instagram" id="instagram" class="form-control" placeholder="https://instagram.com/username" value="{{ old('instagram') }}">
        </div>

        <div class="col-sm-4">
            <!-- Facebook -->
            <label class="form-label" for="facebook">Facebook : </label>
            <input type="url" name="facebook" id="facebook" class="form-control" placeholder="https://facebook.com/username" value="{{ old('facebook') }}">
        </div>

        <div class="col-sm-12 mt-3">
            <button class="btn btn-success float-end" type="submit">Save Profile</button>
        </div>
       </div>
</div>