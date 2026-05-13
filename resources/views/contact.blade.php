<div class="tab-pane fade" id="contact-info" role="tabpanel" aria-labelledby="nav-contact-info-tab">
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="space-y-2">
                <label class="block text-sm font-medium text-gray-700" for="email">Email Address :</label>
                <input type="email" name="email" id="email" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                       placeholder="Enter your email address" value="{{ old('email') }}" required>
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-medium text-gray-700" for="phone_number">Phone Number (WhatsApp optional) :</label>
                <input type="text" name="phone_number" id="phone_number" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                       placeholder="Enter your phone or WhatsApp number" value="{{ old('phone_number') }}">
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-medium text-gray-700" for="websitelink">Website / Portfolio Link :</label>
                <input type="url" name="websitelink" id="websitelink" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                       placeholder="https://yourwebsite.com" value="{{ old('websitelink') }}" required>
            </div>
        </div>

        <div class="border-t pt-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Address</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="space-y-2">
                    <!-- City -->
                    <label class="block text-sm font-medium text-gray-700" for="city">City :</label>
                    <select name="city" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" id="city" required>
                        <option value="">-- Select City --</option>
                        <option value="city" {{ old('city') == 'city' ? 'selected' : '' }}>City</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <!-- State -->
                    <label class="block text-sm font-medium text-gray-700" for="state">State :</label>
                    <select name="state" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" id="state" required>
                        <option value="">-- Select State --</option>
                        <option value="state" {{ old('state') == 'state' ? 'selected' : '' }}>State</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <!-- Country -->
                    <label class="block text-sm font-medium text-gray-700" for="country">Country :</label>
                    <select name="country" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" id="country" required>
                        <option value="">-- Select Country --</option>
                        <option value="country" {{ old('country') == 'country' ? 'selected' : '' }}>Country</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="space-y-2">
                <!-- Online Therapy -->
                <label class="block text-sm font-medium text-gray-700" for="online_method">Available for Online Therapy? :</label>
                <select name="online_method" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" id="online_method" required>
                    <option value="">-- Select Option --</option>
                    <option value="Yes" {{ old('online_method') == 'Yes' ? 'selected' : '' }}>Yes</option>
                    <option value="No" {{ old('online_method') == 'No' ? 'selected' : '' }}>No</option>
                </select>
            </div>
        </div>

        <div class="flex justify-end mt-6">
            <button type="button" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-md transition-colors duration-200" onclick="showTab('#professional-info')">Next</button>
        </div>
    </div>
</div>
