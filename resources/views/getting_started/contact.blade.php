<style>
	.form-label{
		color: black !important;
	}
</style>
<div class="tab-pane fade" id="contact-info" role="tabpanel" aria-labelledby="nav-contact-info-tab">
    <div class="row">
        <div class="col-sm-4">
            <label class="form-label" for="email">Email Address :</label>
            <input type="email" name="email" id="email" class="form-control" 
                   placeholder="Enter your email address" value="{{ old('email') }}" required>
        </div>

        <div class="col-sm-4">
            <label class="form-label" for="phone_number">Phone Number (WhatsApp optional) :</label>
            <input type="text" name="phone_number" id="phone_number" class="form-control" 
                   placeholder="Enter your phone or WhatsApp number" value="{{ old('phone_number') }}">
        </div>

        <div class="col-sm-4">
            <label class="form-label" for="websitelink">Website / Portfolio Link :</label>
            <input type="url" name="websitelink" id="websitelink" class="form-control" 
                   placeholder="https://yourwebsite.com" value="{{ old('websitelink') }}" required>
        </div>

        <label class="mt-3">Address</label>

        <div class="col-sm-4">
            <!-- City -->
            <label class="form-label" for="city">City :</label>
            <select name="city" class="form-control" id="city" required>
                <option value="">-- Select City --</option>
                <option value="city" {{ old('city') == 'city' ? 'selected' : '' }}>City</option>
            </select>
        </div>

        <div class="col-sm-4">
            <!-- State -->
            <label class="form-label" for="state">State :</label>
            <select name="state" class="form-control" id="state" required>
                <option value="">-- Select State --</option>
                <option value="state" {{ old('state') == 'state' ? 'selected' : '' }}>State</option>
            </select>
        </div>

        <div class="col-sm-4">
            <!-- Country -->
            <label class="form-label" for="country">Country :</label>
            <select name="country" class="form-control" id="country" required>
                <option value="">-- Select Country --</option>
                <option value="country" {{ old('country') == 'country' ? 'selected' : '' }}>Country</option>
            </select>
        </div>

        <div class="col-sm-4">
            <!-- Online Therapy -->
            <label class="form-label" for="online_method">Available for Online Therapy? :</label>
            <select name="online_method" class="form-control" id="online_method" required>
                <option value="">-- Select Option --</option>
                <option value="Yes" {{ old('online_method') == 'Yes' ? 'selected' : '' }}>Yes</option>
                <option value="No" {{ old('online_method') == 'No' ? 'selected' : '' }}>No</option>
            </select>
        </div>

        <div class="col-sm-12 mt-3">
            <button class="btn btn-primary float-end" onclick="document.getElementById('professional-info-tab').click()">Next</button>
        </div>
    </div>
</div>
