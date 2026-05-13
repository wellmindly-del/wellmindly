<div class="tab-pane fade" id="professional-info" role="tabpanel" aria-labelledby="nav-professional-info-tab">
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="space-y-2">
                <!-- Specialization -->
                <label class="block text-sm font-medium text-gray-700" for="specialization">Specialization / Expertise : </label>
                <select name="specialization" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" id="specialization" required>
                    <option value="">-- Select Specialization --</option>
                    <option value="depression" {{ old('specialization') == 'depression' ? 'selected' : '' }}>Depression</option>
                    <option value="anxiety" {{ old('specialization') == 'anxiety' ? 'selected' : '' }}>Anxiety</option>
                    <option value="marriage_counseling" {{ old('specialization') == 'marriage_counseling' ? 'selected' : '' }}>Marriage Counseling</option>
                    <option value="trauma" {{ old('specialization') == 'trauma' ? 'selected' : '' }}>Trauma</option>
                    <option value="child_therapy" {{ old('specialization') == 'child_therapy' ? 'selected' : '' }}>Child Therapy</option>
                </select>
            </div>

            <div class="space-y-2">
                <!-- Degrees & Qualifications -->
                <label class="block text-sm font-medium text-gray-700" for="qualification">Degrees & Qualifications : </label>
                <select id="qualification" name="qualification" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">-- Select Qualification --</option>
                    <option value="ma_psychology" {{ old('qualification') == 'ma_psychology' ? 'selected' : '' }}>MA Psychology</option>
                    <option value="phd" {{ old('qualification') == 'phd' ? 'selected' : '' }}>PhD</option>
                </select>
            </div>

            <div class="space-y-2">
                <!-- License -->
                <label class="block text-sm font-medium text-gray-700" for="reg_no">License/Registration Number : </label>
                <input type="text" name="reg_no" id="reg_no" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" value="{{ old('reg_no') }}">
            </div>

            <div class="space-y-2">
                <!-- Experience -->
                <label class="block text-sm font-medium text-gray-700" for="experience">Years of Experience : </label>
                <input type="number" name="experience" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" id="experience" value="{{ old('experience') }}">
            </div>
        </div>

        <div class="space-y-4">
            <!-- Languages -->
            <label class="block text-sm font-medium text-gray-700" for="language">Languages Spoken : </label>
            <div class="flex flex-wrap gap-4">
                <label class="flex items-center space-x-2">
                    <input type="checkbox" name="language[]" value="English" {{ in_array('English', old('language', [])) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    <span class="text-sm text-gray-700">English</span>
                </label>
                <label class="flex items-center space-x-2">
                    <input type="checkbox" name="language[]" value="Hindi" {{ in_array('Hindi', old('language', [])) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    <span class="text-sm text-gray-700">Hindi</span>
                </label>
                <label class="flex items-center space-x-2">
                    <input type="checkbox" name="language[]" value="Regional" {{ in_array('Regional', old('language', [])) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    <span class="text-sm text-gray-700">Regional</span>
                </label>
            </div>
        </div>

        <div class="flex justify-end mt-6">
            <button type="button" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-md transition-colors duration-200" onclick="showTab('#session-info')">Next</button>
        </div>
    </div>
</div>