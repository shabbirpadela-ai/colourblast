                    <div class="child_1" data-id="1"> 
                        <div class="c-input">
                            <div class="c-flex">
                                <label for="">First</label>
                                <input type="text" name="first_name_1" id="first_name_1" required>
                            </div>
                            <div class="c-flex">
                                <label for="">Last</label>
                                <input type="text" name="last_name_1" id="last_name_1" required>
                            </div>
                        </div>
                        <div class="c-input">
                            <div class="c-flex">
                                <label for="">Child 1 Class 1 </label>
                                <div class="c-dropdown">
                                    <select class="dropdown-select" name="option_class_1" id="option_class_1" required>
                                        <option value="" disabled selected hidden>Choose</option> 
                                        <option value="class 1">Class 1</option>
                                        <option value="class 2">Class 2</option>
                                        <option value="class 3">Class 3</option>
                                    </select>
                                    <div class="dropdown-display">Select Option</div>
                                    <div class="c-dropdown-options">
                                        <div class="dropdown-option">Class 1</div>
                                        <div class="dropdown-option">Class 2</div>
                                        <div class="dropdown-option">Class 3</div>
                                    </div>
                                </div>
                            </div>
                            <div class="c-flex">
                                <label for="">Child 1 Class 2 </label>
                                <div class="c-dropdown">
                                    <select class="dropdown-select" name="option_class_2" id="option_class_2" required>
                                        <option value="" disabled selected hidden>Choose</option> 
                                        <option value="class 1">Class 1</option>
                                        <option value="class 2">Class 2</option>
                                        <option value="class 3">Class 3</option>
                                    </select>
                                    <div class="dropdown-display">Select Option</div>
                                    <div class="c-dropdown-options">
                                        <div class="dropdown-option">Class 1</div>
                                        <div class="dropdown-option">Class 2</div>
                                        <div class="dropdown-option">Class 3</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="c-input">
                            <div class="c-flex">
                                <label for="">Fundraising Goal </label>
                                <div class="c-dropdown">
                                    <select class="dropdown-select" name="fundraising_goal" id="fundraising_goal" required>
                                        <option value="" disabled selected hidden>Choose</option>
                                        <option value="2500">$ 2500</option>
                                        <option value="1500">$ 1500</option>
                                        <option value="1000">$ 1000</option>
                                        <option value="750">$ 750</option>
                                        <option value="500">$ 500</option>
                                        <option value="400">$ 400</option>
                                        <option value="250">$ 250</option>
                                        <option value="150">$ 150</option>
                                        <option value="100">$ 100</option>
                                        <option value="50">$ 50</option>
                                        <option value="20">$ 20</option>
                                        <option value="10">$ 10</option>
                                        <option value="5">$ 5</option>
                                    </select>
                                    <div class="dropdown-display">Select Option</div>
                                    <div class="c-dropdown-options">
                                        <div class="dropdown-option">Option 1</div>
                                        <div class="dropdown-option">$ 2500</div>
                                        <div class="dropdown-option">$ 1500</div>
                                        <div class="dropdown-option">$ 1000</div>
                                        <div class="dropdown-option">$ 750</div>
                                        <div class="dropdown-option">$ 500</div>
                                        <div class="dropdown-option">$ 400</div>
                                        <div class="dropdown-option">$ 250</div>
                                        <div class="dropdown-option">$ 150</div>
                                        <div class="dropdown-option">$ 100</div>
                                        <div class="dropdown-option">$ 50</div>
                                        <div class="dropdown-option">$ 20</div>
                                        <div class="dropdown-option">$ 10</div>
                                        <div class="dropdown-option">$ 5</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <!-- Nickname Block -->
                            <div class="nickname-box">
                                <h4>Nickname Required</h4>
                                <span id="nicknameHelpBtn">?</span>

                                <!-- Tooltip -->
                                <div class="nickname-tooltip" id="nicknameTooltip">
                                    Use if you require a Nickname for media concerns or easier reference.
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="option_1" id="yesOption_1" value="yes">
                                    <label class="form-check-label" for="yesOption">Yes</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="option_1" id="noOption_1" value="no">
                                    <label class="form-check-label" for="noOption">No</label>
                                </div>
                            </div>
                            <div class="col-lg-6" id="inputSection" style="display: none;">
                                <label for="extraInput" class="form-label">Profile Nickname: The specified nickname will serve as the participant's profile name for their fundraising link. Spaces and special characters are not able to be used in nicknames.</label>
                                <input type="text" class="form-control" name="nickname_1" id="nickname_1" placeholder="Your input here">
                            </div>
                        </div>
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-6">
                                    <label class="choose-avatar d-block">Choose Avatar Option:</label>
                                    <div class="ca-form-check">
                                        <input class="form-check-input" type="radio" name="avatarOption_1" id="predefined" value="predefined">
                                        <label class="form-check-label" for="predefined">Select from Pre-defined Images</label>
                                    </div>
                                    <div class="ca-form-check">
                                        <input class="form-check-input" type="radio" name="avatarOption_1" id="avatarOption_1" value="custom">
                                        <label class="form-check-label" for="custom">Create Custom Avatar</label>
                                    </div>
                                </div>
                            </div>
                            <div id="predefinedSection" class="mt-4" style="display: none;">
                                <h5>Select a Pre-defined Image:</h5>
                                <div class="row">
                                    <!-- 9 avatar images in col-lg-2 -->
                                    <div class="col-lg-2 mb-3" onclick="selectAvatar(this)">
                                        <img src="/website/assets/images/pre1.jpeg" class="border rounded avatar-img">
                                    </div>
                                    <div class="col-lg-2 mb-3" onclick="selectAvatar(this)">
                                        <img src="/website/assets/images/pre2.jpeg" class="border rounded avatar-img">
                                    </div>
                                    <div class="col-lg-2 mb-3" onclick="selectAvatar(this)">
                                        <img src="/website/assets/images/pre3.jpeg" class="border rounded avatar-img">
                                    </div>
                                    <div class="col-lg-2 mb-3" onclick="selectAvatar(this)">
                                        <img src="/website/assets/images/pre4.jpeg" class="border rounded avatar-img">
                                    </div>
                                    <div class="col-lg-2 mb-3" onclick="selectAvatar(this)">
                                        <img src="/website/assets/images/pre5.jpeg" class="border rounded avatar-img">
                                    </div>
                                    <div class="col-lg-2 mb-3" onclick="selectAvatar(this)">
                                        <img src="/website/assets/images/pre6.jpeg" class="border rounded avatar-img">
                                    </div>
                                    <div class="col-lg-2 mb-3" onclick="selectAvatar(this)">
                                        <img src="/website/assets/images/pre7.jpeg" class="border rounded avatar-img">
                                    </div>
                                    <div class="col-lg-2 mb-3" onclick="selectAvatar(this)">
                                        <img src="/website/assets/images/pre8.jpeg" class="border rounded avatar-img">
                                    </div>
                                    <div class="col-lg-2 mb-3" onclick="selectAvatar(this)">
                                        <img src="/website/assets/images/pre9.jpeg" class="border rounded avatar-img">
                                    </div>
                                </div>
                            </div>
                            <!-- Custom Avatar Button Section -->
                            <div id="customSection" class="mt-4" style="display: none;">
                                <button type="button" class="cS-btn" onclick="openPopup(event)">Generate Avatar for Child 1</button>
                            </div>
                        </div>
                        <!-- white background -->
                        <div class="white-backBlue">
                            <div class="cb-heading" onclick="toggleContent()">
                                <span class="cb-arrow" id="arrow">▼</span> OPTIONAL EXTRAS TO WEAR AT YOUR COLOUR BLAST EVENT
                                <span class="cb-close-btn" onclick="toggleContent(event)">
                                    <img src="/website/assets/icons/x.png" alt="">
                                </span>
                            </div>
                            <div class="cb-container" id="cbContent">
                                <div class="wGreen-h">
                                    <p>
                                        A fantastic addition to a participant’s Colour Blast event experience.
                                        Participants can wear these items on event day, and after the event is accomplished.
                                        A truly wonderful keepsake for students.
                                    </p>
                                </div>
                                <!-- T-Shirt Row -->
                                <div class="cb-row">
                                    <div class="cb-left">
                                        <div class="cb-title">$10 COLOUR FRENZY/BLAST TSHIRT : $0</div>
                                        <div class="cb-desc">
                                            High-quality print and high-quality material mean purchasers will get good wear out of their Colour Blast T-shirt on event day and beyond. Mixed style of I did the Colour "Frenzy" or I did the Colour "Blast"
                                        </div>
                                        <div class="cb-dropdown" id="tshirtDropdown">
                                            <select>
                                                <option disabled selected>Choose</option>
                                                <option>Size 5</option>
                                                <option>Size 7</option>
                                                <option>Size 9</option>
                                                <option>Size 12</option>
                                                <option>Size M</option>
                                                <option>Size S</option>
                                                <option>Size Xs</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="cb-right">
                                        <img src="/website/assets/images/t-shirt.png" class="cb-img" alt="T-Shirt">
                                        <span class="color-trigger">?</span>
                                        <div class="cb-controls">
                                            <button type="button" class="cb-btn" onclick="updateCount('tshirt', -1)">-</button>
                                            <div class="cb-count" id="tshirtCount">0</div>
                                            <button type="button" class="cb-btn" onclick="updateCount('tshirt', 1)">+</button>
                                        </div>
                                    </div>
                                    <!-- Blue Popup -->
                                    <div class="my-color-shirt">
                                        <div class="my-color-content">
                                            <img src="/website/assets/images/shirt-pop.png" alt="T-Shirt">
                                        </div>
                                    </div>
                                </div>

                                <!-- Hat Row -->
                                <div class="cb-row">
                                    <div class="cb-left">
                                        <div class="cb-title">$10 COLOUR FRENZY/BLAST BUCKET HAT : $0</div>
                                        <div class="cb-desc">
                                            High-quality reversible and resizable bucket hat. One size fits all as the clever design allows for toggle resizing. Reversible with dark blue inside for multipurpose wear on event day and beyond! Mixed style of Colour "Frenzy" or Colour "Blast"
                                        </div>

                                        <!-- ✅ Always-visible Dropdown for Hat -->
                                        <div class="cb-dropdown" style="display: block;">
                                            <select>
                                                <option disabled selected>Select Extra Amount</option>
                                                <option>$5</option>
                                                <option>$10</option>
                                                <option>$15</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="cb-right">
                                        <img src="/website/assets/images/hat.png" class="cb-img" alt="Hat">
                                        <span class="color-trigger">?</span>
                                        <div class="cb-controls">
                                            <button type="button" class="cb-btn" onclick="updateCount('hat', -1)">-</button>
                                            <div class="cb-count" id="hatCount">0</div>
                                            <button type="button" class="cb-btn" onclick="updateCount('hat', 1)">+</button>
                                        </div>
                                    </div><!-- Blue Popup -->
                                    <div class="my-color-shirt">
                                        <div class="my-color-content">
                                            <img src="/website/assets/images/hat.png" alt="T-Shirt">
                                        </div>
                                    </div>
                                </div>
                                <div class="lastW-h">
                                    <p>Merchandise order are scheduled for delivery to the organisation in accordance with their bulk product delivery. The distributor process will be at the discretion f the organisation. For more details on when merchandise orders will be distributed, kindly contact for your organisation directly for further assistance
                                    </p>
                                </div>
                            </div>
                        </div> 
                    </div>