@extends('parent.layouts.app')

@section('content')
<section class="faq-sec">
    <div class="container">
        <div class="faq-h">
            <h1>FAQ's</h1>
        </div>
        <div class="accordion" id="accordionExample">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                        WHAT IS A COLOUR BLAST EVENT?
                    </button>
                </h2>
                <div id="collapseOne" class="accordion-collapse collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        A Colour Blast event promotes physical activity, fosters community and camaraderie, creates fun-filled moments, brings smiles, and spreads colourful happiness to its participants. It allows individuals to engage in outdoor activities, enjoy the vibrant atmosphere, and create lasting memories together. Whether it’s running through colour stations, navigating an obstacle course, or simply revelling in the joy of the event, Colour Blast brings people together to experience a day filled with excitement and energy.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                        WHAT DO WE NEED FOR THE EVENT?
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
                        DOES THE COLOUR WASH OUT?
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
                        ARE THE COLOUR AND BUBBLES SAFE?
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
                        HOW DO PARTICIPANTS ENGAGE IN FUNDRAISING?
                    </button>
                </h2>
                <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        Each organisation will have a customised fundraising website designed specifically for their event. The organisation will provide detailed instructions on registering and initiating the fundraising process. Upon registration, each participant will be given a unique fundraising link. This link can be shared with friends and family, enabling them to make donations and contribute towards your individual fundraising efforts, as well as support the fundraising goals of the school or club.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                        IS THE WEBSITE SAFE FOR CHILDREN?
                    </button>
                </h2>
                <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        Our fundraising platform is designed with stringent safety measures. We employ restricted search features and modify naming conventions, displaying only your child's first name, the initial of their last name, and their class code. We can provide further name alteration options in unique cases where additional measures are necessary. There are no photographs of participants on the fundraising platform.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                        WHERE DOES THE FUNDRAISING MONEY GO?
                    </button>
                </h2>
                <div id="collapseSeven" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        Fundraising plays a vital role in supporting various initiatives for schools and clubs. The Colour Blast fundraising platform is known for its generosity within the fundraising community. Funds raised from Colour Blast school fundraising events have contributed to initiatives such as acquiring new sporting equipment, organising enriching excursions, improving facilities, and more! To gain specific details about your organisation's fundraising objectives, we recommend contacting them directly for clarification.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight">
                        WHEN DOES FUNDRAISING END?
                    </button>
                </h2>
                <div id="collapseEight" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        To stay updated on the remaining time for fundraising, you can refer to the live countdown available on the fundraiser dashboard, participant fundraising page, and organisation's main fundraising page. It is advisable to refer to any correspondence provided by your organisation or directly consult with them to ensure accurate information regarding the end date of the fundraising campaign.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNine" aria-expanded="false" aria-controls="collapseNine">
                        ACCESSING GIFT CARD CREDIT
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
                        MERCHANDISE ORDERS
                    </button>
                </h2>
                <div id="collapseTen" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        Merchandise orders are scheduled for delivery to the organisation in accordance with their bulk product delivery date. The distribution process will be at the discretion of the organisation. For more details on when merchandise orders will be distributed, kindly contact your organisation directly for further assistance.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEleven" aria-expanded="false" aria-controls="collapseEleven">
                        MERCHANDISE ORDER & CHANGES
                    </button>
                </h2>
                <div id="collapseEleven" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        The cutoff for new merchandise orders and changes to existing merchandise orders will be 20 calendar days prior to the event date. This time frame is allocated to facilitate shipping and handling to your organisation.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection