<div class="tab-pane fade" id="session-info" role="tabpanel" aria-labelledby="nav-session-info-tab">
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="space-y-2">
                <!-- Mode of Session -->
                <label class="block text-sm font-medium text-gray-700" for="mode_session">Mode of Session : </label>
                <select id="mode_session" name="mode_session" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">-- Select Mode --</option>
                    <option value="online" {{ old('mode_session') == 'online' ? 'selected' : '' }}>Online</option>
                    <option value="in_person" {{ old('mode_session') == 'in_person' ? 'selected' : '' }}>In-person</option>
                    <option value="both" {{ old('mode_session') == 'both' ? 'selected' : '' }}>Both</option>
                </select>
            </div>

            <div class="space-y-2">
                <!-- Session Duration -->
                <label class="block text-sm font-medium text-gray-700" for="session_duration">Session Duration : </label>
                <select id="session_duration" name="session_duration" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">-- Select Duration --</option>
                    <option value="30" {{ old('session_duration') == '30' ? 'selected' : '' }}>30 Minutes</option>
                    <option value="45" {{ old('session_duration') == '45' ? 'selected' : '' }}>45 Minutes</option>
                    <option value="60" {{ old('session_duration') == '60' ? 'selected' : '' }}>60 Minutes</option>
                </select>
            </div>

            <div class="space-y-2">
                <!-- Availability -->
                <label class="block text-sm font-medium text-gray-700" for="availability">Availability Schedule : </label>
                <input type="text" name="availability" id="availability" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="e.g. Mon-Fri, 10am-5pm" value="{{ old('availability') }}">
            </div>

            <div class="space-y-2">
                <!-- Consultation Fee -->
                <label class="block text-sm font-medium text-gray-700" for="fee">Consultation Fee (per session/hour) : </label>
                <input type="number" name="fee" id="fee" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" value="{{ old('fee') }}">
            </div>

            <div class="space-y-2">
                <!-- Free First Session -->
                <label class="block text-sm font-medium text-gray-700" for="free_session">Free First Session? : </label>
                <select id="free_session" name="free_session" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">-- Select Option --</option>
                    <option value="yes" {{ old('free_session') == 'yes' ? 'selected' : '' }}>Yes</option>
                    <option value="no" {{ old('free_session') == 'no' ? 'selected' : '' }}>No</option>
                </select>
            </div>
        </div>
        
        <div class="flex justify-end mt-6">
            <button type="button" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-md transition-colors duration-200" onclick="showTab('#additional-info')">Next</button> 
        </div>
    </div>
</div>

<div class="tab-pane fade" id="additional-info" role="tabpanel" aria-labelledby="nav-additional-info-tab">
    <div class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="space-y-2">
                <!-- Short Bio -->
                <label class="block text-sm font-medium text-gray-700" for="bio">Short Bio / About Me : </label>
                <textarea name="bio" id="bio" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" rows="3" placeholder="Write a short bio...">{{ old('bio') }}</textarea>
            </div>

            <div class="space-y-2">
                <!-- Approach / Therapy Style -->
                <label class="block text-sm font-medium text-gray-700" for="therapy_style">Approach / Therapy Style : </label>
                <select id="therapy_style" name="therapy_style" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">-- Select Therapy Style --</option>
                    <option value="cbt" {{ old('therapy_style') == 'cbt' ? 'selected' : '' }}>Cognitive Behavioral Therapy (CBT)</option>
                    <option value="dbt" {{ old('therapy_style') == 'dbt' ? 'selected' : '' }}>Dialectical Behavioral Therapy (DBT)</option>
                    <option value="psychoanalysis" {{ old('therapy_style') == 'psychoanalysis' ? 'selected' : '' }}>Psychoanalysis</option>
                    <option value="gestalt" {{ old('therapy_style') == 'gestalt' ? 'selected' : '' }}>Gestalt Therapy</option>
                    <option value="humanistic" {{ old('therapy_style') == 'humanistic' ? 'selected' : '' }}>Humanistic</option>
                </select>
            </div>

            <div class="space-y-2">
                <!-- Achievements / Awards -->
                <label class="block text-sm font-medium text-gray-700" for="achievements">Achievements / Awards : </label>
                <textarea name="achievements" id="achievements" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" rows="3" placeholder="List your achievements...">{{ old('achievements') }}</textarea>
            </div>

            <div class="space-y-2">
                <!-- Upload Certificates -->
                <label class="block text-sm font-medium text-gray-700" for="certificates">Upload Certificates / Documents (PDF/JPG) : </label>
                <input type="file" name="certificates[]" id="certificates" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" accept=".pdf,.jpg,.jpeg,.png" multiple>
            </div>
        </div>

        <div class="border-t pt-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Social Media Links</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="space-y-2">
                    <!-- LinkedIn -->
                    <label class="block text-sm font-medium text-gray-700" for="linkedin">LinkedIn : </label>
                    <input type="url" name="linkedin" id="linkedin" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="https://linkedin.com/in/username" value="{{ old('linkedin') }}">
                </div>

                <div class="space-y-2">
                    <!-- Instagram -->
                    <label class="block text-sm font-medium text-gray-700" for="instagram">Instagram : </label>
                    <input type="url" name="instagram" id="instagram" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="https://instagram.com/username" value="{{ old('instagram') }}">
                </div>

                <div class="space-y-2">
                    <!-- Facebook -->
                    <label class="block text-sm font-medium text-gray-700" for="facebook">Facebook : </label>
                    <input type="url" name="facebook" id="facebook" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="https://facebook.com/username" value="{{ old('facebook') }}">
                </div>
            </div>
        </div>

        <div class="flex justify-end mt-6">
            <button class="bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-6 rounded-md transition-colors duration-200" type="submit">Save Profile</button>
        </div>
    </div>
</div>