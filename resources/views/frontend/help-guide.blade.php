@extends('frontend.layouts.app')

@section('content')

<section class="faq-sec">
    <div class="container">
        <div class="faq-h">
            <h1>Help Guide</h1>
        </div>
        <div class="accordion" id="accordionExample">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                        MERCHANDISE ORDERS
                    </button>
                </h2>
                <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        Merchandise orders are scheduled for delivery to the organisation in accordance with their bulk product delivery date. The distribution process will be at the discretion of the organisation. For more details on when merchandise orders will be distributed, kindly contact your organisation directly for further assistance.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                       How to Handle Offline Donations With the Sponsorship Forms
                    </button>
                </h2>
                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        When preparing for the event, it's important to consider a few items to bring along. However, please note that the specific requirements may vary depending on the organisation. We can provide some general suggestions:
                        1.Wear shoes and clothing that you don't mind getting colourful. We suggest opting for white garments, as the colours will appear more vibrant on white fabric.
                        2.Packing a towel can be helpful for various purposes, such as cleaning off after the event or for use during the car ride home.
                        It is advisable to check the requirements or specific instructions provided by your organisation regarding what to bring for the event. They will have the necessary information to ensure you are properly prepared and equipped for the event.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                        Who to Contact if You Need Support
                    </button>
                </h2>
                <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        Yes! Our specially formulated colour powder is designed to wash out. However, it's important to note that in rare cases, some items may retain a slight tint if they are unsealed or made of bleached material. Therefore, we recommend wearing clothing you don't mind getting colourful to ensure the best experience.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                        What Do the Incentive Badges Mean for Fundraisers
                    </button>
                </h2>
                <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        Absolutely! We assure you that our products are safe and environmentally friendly. Our formulas are gluten-free, allergen-free, and pose minimal respiratory hazards. For more information or to view our Material Safety Data Sheets (MSDS), please visit our website at www.colourblast.com.au/msds.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                        How to See Which Class or Group Has Raised the Most
                    </button>
                </h2>
                <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        An organiser can identify which class or group is the highest fundraiser by running a simple report. On the organisation’s dashboard – in the reports section, select donation report and export the report to excel. You can either sort and filter in excel or browse through the list of classes to identify which class or group has raised the most.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                        How to See the Highest Fundraiser
                    </button>
                </h2>
                <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        An organiser can identify who the highest fundraiser is by running a simple report or viewing the leader board. On the organisation’s dashboard – in the reports section, select donation report and export the report to excel. You can either sort and filter in excel or browse through the list to identify who has raised the most. View the leader board on the organisation dashboard or the main fundraising page. The top 5 fundraisers are listed on the leader board.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                        How to Find Your School or Club Fundraising Page
                    </button>
                </h2>
                <div id="collapseSeven" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        On the organiser’s dashboard, click on the ‘fundraising’ page. This will link you to the school or club’s main fundraising page.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight">
                        How to Edit the Parent Take Home Letter
                    </button>
                </h2>
                <div id="collapseEight" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        The take-home letter is in an editable word document. Once you have downloaded the take-home letter from your organiser’s dashboard, you can easily edit the template with your school or club’s logo, contact info and event information.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNine" aria-expanded="false" aria-controls="collapseNine">
                        How Do Participants Get Their Incentive Prizes
                    </button>
                </h2>
                <div id="collapseNine" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        After the fundraising campaign concludes, you will receive an email within 14 days containing details about your gift card credit. This email will be sent to the email address you provided during registration. To redeem your credit and obtain a gift card for your chosen retailer, please follow the instructions in the email. For all gift card related assistance, please email support@colourblast2.initialdemo.com
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTen" aria-expanded="false" aria-controls="collapseTen">
                        How to Download the Fundraising Certificate
                    </button>
                </h2>
                <div id="collapseTen" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        On the organiser’s dashboard, click the download button beside ‘Fundraising Certificate’. Once the certificate has been downloaded, save it to a folder for future reference.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEleven" aria-expanded="false" aria-controls="collapseEleven">
                        How to Use the Social Media Images
                    </button>
                </h2>
                <div id="collapseEleven" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        Download the social media post graphics from the resources and templates section of the organiser’s dashboard. Upload the image to your Facebook page with an accompanying post that advises and advertises your event and fundraising. The image will catch the viewer’s eye as well as inform them of the relevant information attached to your event. As well as posting the social media images, we suggest changing your social media cover photo to the one attached on the organiser’s dashboard. Anyone who visits your Facebook page will immediately be welcomed by the colourful fun cover photo.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEleven" aria-expanded="false" aria-controls="collapseEleven">
                        How to Share to Facebook or Email
                    </button>
                </h2>
                <div id="collapseEleven" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        On the organiser’s dashboard, click on the fundraising ‘page’, scroll to the purple section, and click the Facebook icon. This will link you directly to Facebook. Log in to the chosen Facebook account and share the link to the feed. To share via email, click the envelope icon and follow the prompts to email out the page link. To copy the direct link, click the page icon and share the link where required.
                    </div>
                </div>
            </div>
            
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEleven" aria-expanded="false" aria-controls="collapseEleven">
                        Tips for Fundraising and Advertising Your Event
                    </button>
                </h2>
                <div id="collapseEleven" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        There are many great ways to advertise your event. See the list below for ideas:
                        Email - access the relevant database of email addresses and send out an email advising everything you want your community to know.
                        See the event flyer and take-home letter available on your organisation’s dashboard.
                        Social media - Facebook, Instagram, Twitter, etc.
                        Alternative platforms to share your event and gain the interest of donors and sponsors.
                        Flyers and take-home letters - The informative take-home letter and the colourful event flyer are a great way to share information and build excitement.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEleven" aria-expanded="false" aria-controls="collapseEleven">
                        How to Increase Your Fundraising Goal
                    </button>
                </h2>
                <div id="collapseEleven" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        On the organiser dashboard, click ‘edit website’, scroll to ‘fundraising goal’, and type in your new goal.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEleven" aria-expanded="false" aria-controls="collapseEleven">
                        How to Update Your Fundraising Page
                    </button>
                </h2>
                <div id="collapseEleven" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        An organiser can update their page from the organisation’s dashboard. Click ‘edit website’, adjust the fields you need, and click ‘update’.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEleven" aria-expanded="false" aria-controls="collapseEleven">
                        How to Search for a Registered Fundraiser
                    </button>
                </h2>
                <div id="collapseEleven" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        You can search from the organisation’s dashboard under ‘reports’, selecting ‘profile report’ and typing their name. You can also search in the green ‘Find a profile and donate’ section.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEleven" aria-expanded="false" aria-controls="collapseEleven">
                        How to Download Reports
                    </button>
                </h2>
                <div id="collapseEleven" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        On the organisation’s dashboard, go to the reporting section at the bottom. Choose a report type and class or group. You can also pick an individual. Reports can be downloaded to Excel or PDF or printed.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEleven" aria-expanded="false" aria-controls="collapseEleven">
                        How to Edit a Student Name or Class
                    </button>
                </h2>
                <div id="collapseEleven" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        Go to the Manage Profile section, search for the child’s name, click edit, update their details, and save.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection