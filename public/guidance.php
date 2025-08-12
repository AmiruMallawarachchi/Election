<?php 
$activePage = 'guidance'; 
include 'header.php'; 
?>
<main class="container">
    <div class="main-card" id="guidance">
        <h2 class="section-title">Guidance</h2>
        
        <div class="accordion" id="guidanceAccordion">
            <!-- How to Register as a Voter -->
            <div class="accordion-item">
                <h3 class="accordion-header" id="registrationHeader">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#registrationCollapse" aria-expanded="true" aria-controls="registrationCollapse">
                        How to Register as a Voter
                    </button>
                </h3>
                <div id="registrationCollapse" class="accordion-collapse collapse show" aria-labelledby="registrationHeader" data-bs-parent="#guidanceAccordion">
                    <div class="accordion-body">
                        <h4>Step-by-step guide to register as a voter in Sri Lanka</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Eligibility Requirements:</h5>
                                <ul>
                                    <li><strong>Age:</strong> Must be 18 years or older on the qualifying date</li>
                                    <li><strong>Citizenship:</strong> Sri Lankan citizen by birth or registration</li>
                                    <li><strong>Residence:</strong> Must be a resident of Sri Lanka</li>
                                    <li><strong>Mental Capacity:</strong> Must be of sound mind</li>
                                    <li><strong>Criminal Record:</strong> Not disqualified due to criminal convictions</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5>Required Documents:</h5>
                                <ul>
                                    <li><strong>NIC (National Identity Card):</strong> Valid Sri Lankan NIC</li>
                                    <li><strong>Birth Certificate:</strong> Original or certified copy</li>
                                    <li><strong>Address Proof:</strong> Utility bills or rental agreements</li>
                                    <li><strong>Passport Photos:</strong> 2 recent passport-size photographs</li>
                                    <li><strong>Form 1A:</strong> Voter registration application form</li>
                                </ul>
                            </div>
                        </div>
                        <h5>Registration Process:</h5>
                        <ol>
                            <li><strong>Visit Grama Niladhari Office:</strong> Go to your local Grama Niladhari (village officer) office</li>
                            <li><strong>Submit Application:</strong> Complete Form 1A with all required documents</li>
                            <li><strong>Verification:</strong> Officer verifies your identity and residence</li>
                            <li><strong>Approval:</strong> Application is approved by the Election Commission</li>
                            <li><strong>Voter ID:</strong> Receive your voter identification number</li>
                        </ol>
                        <div class="alert alert-info">
                            <strong>Online Registration:</strong> You can also register online through the Election Commission website or visit our <a href="register.php">registration page</a>.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Election Day Procedure -->
            <div class="accordion-item">
                <h3 class="accordion-header" id="electionDayHeader">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#electionDayCollapse" aria-expanded="false" aria-controls="electionDayCollapse">
                        Election Day Procedure
                    </button>
                </h3>
                <div id="electionDayCollapse" class="accordion-collapse collapse" aria-labelledby="electionDayHeader" data-bs-parent="#guidanceAccordion">
                    <div class="accordion-body">
                        <h4>What to expect on Presidential Election Day in Sri Lanka</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Before Voting:</h5>
                                <ul>
                                    <li><strong>Check Polling Station:</strong> Verify your assigned polling station location</li>
                                    <li><strong>Bring Documents:</strong> NIC and voter ID (if available)</li>
                                    <li><strong>Dress Code:</strong> Wear appropriate clothing (no political symbols)</li>
                                    <li><strong>Timing:</strong> Polling stations open from 7:00 AM to 4:00 PM</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5>At the Polling Station:</h5>
                                <ul>
                                    <li><strong>Queue:</strong> Join the line at your assigned polling station</li>
                                    <li><strong>Identity Check:</strong> Present your NIC for verification</li>
                                    <li><strong>Ballot Paper:</strong> Receive official ballot paper with candidate symbols</li>
                                    <li><strong>Voting Booth:</strong> Mark your choice in private</li>
                                    <li><strong>Ballot Box:</strong> Deposit your ballot in the sealed box</li>
                                </ul>
                            </div>
                        </div>
                        <h5>Voting Process:</h5>
                        <ol>
                            <li><strong>Entry:</strong> Enter polling station and show your NIC</li>
                            <li><strong>Registration:</strong> Your name is checked against the voter list</li>
                            <li><strong>Ballot:</strong> Receive ballot paper with candidate symbols</li>
                            <li><strong>Marking:</strong> Mark your choice with the provided stamp</li>
                            <li><strong>Folding:</strong> Fold ballot and deposit in ballot box</li>
                            <li><strong>Exit:</strong> Leave polling station immediately</li>
                        </ol>
                        <div class="alert alert-warning">
                            <strong>Important:</strong> Photography, campaigning, or discussing politics is strictly prohibited within 100 meters of polling stations.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Voter Rights and Responsibilities -->
            <div class="accordion-item">
                <h3 class="accordion-header" id="rightsHeader">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#rightsCollapse" aria-expanded="false" aria-controls="rightsCollapse">
                        Voter Rights and Responsibilities
                    </button>
                </h3>
                <div id="rightsCollapse" class="accordion-collapse collapse" aria-labelledby="rightsHeader" data-bs-parent="#guidanceAccordion">
                    <div class="accordion-body">
                        <h4>Your rights and responsibilities as a Sri Lankan voter</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Voter Rights:</h5>
                                <ul>
                                    <li><strong>Right to Vote:</strong> Every eligible citizen has the right to vote</li>
                                    <li><strong>Secret Ballot:</strong> Your vote is confidential and secret</li>
                                    <li><strong>Equal Treatment:</strong> All voters are treated equally regardless of background</li>
                                    <li><strong>Accessibility:</strong> Polling stations must be accessible to all voters</li>
                                    <li><strong>Complaint Rights:</strong> Right to report violations or irregularities</li>
                                    <li><strong>Information:</strong> Right to receive accurate election information</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5>Voter Responsibilities:</h5>
                                <ul>
                                    <li><strong>Register:</strong> Register to vote before the deadline</li>
                                    <li><strong>Verify Information:</strong> Check your polling station and voter details</li>
                                    <li><strong>Follow Rules:</strong> Obey all election laws and regulations</li>
                                    <li><strong>Respect Others:</strong> Be respectful to other voters and officials</li>
                                    <li><strong>Report Issues:</strong> Report any violations or problems</li>
                                    <li><strong>Stay Informed:</strong> Learn about candidates and their policies</li>
                                </ul>
                            </div>
                        </div>
                        <h5>What You Cannot Do:</h5>
                        <ul>
                            <li>Vote more than once in the same election</li>
                            <li>Campaign within 100 meters of polling stations</li>
                            <li>Take photographs inside polling stations</li>
                            <li>Intimidate or influence other voters</li>
                            <li>Wear clothing with political symbols</li>
                            <li>Bring weapons or dangerous items</li>
                        </ul>
                        <div class="alert alert-success">
                            <strong>Remember:</strong> Voting is both a right and a responsibility. Your vote helps shape the future of Sri Lanka.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Voter Rules and Regulations -->
            <div class="accordion-item">
                <h3 class="accordion-header" id="rulesHeader">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#rulesCollapse" aria-expanded="false" aria-controls="rulesCollapse">
                        Voter Rules and Regulations
                    </button>
                </h3>
                <div id="rulesCollapse" class="accordion-collapse collapse" aria-labelledby="rulesHeader" data-bs-parent="#guidanceAccordion">
                    <div class="accordion-body">
                        <h4>Official rules and regulations for Sri Lankan elections</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Election Laws:</h5>
                                <ul>
                                    <li><strong>Presidential Elections Act No. 15 of 1981</strong></li>
                                    <li><strong>Parliamentary Elections Act No. 1 of 1981</strong></li>
                                    <li><strong>Local Authorities Elections Ordinance</strong></li>
                                    <li><strong>Election Commission Act No. 1 of 2023</strong></li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5>Key Regulations:</h5>
                                <ul>
                                    <li><strong>Voter Registration:</strong> Must register at least 30 days before election</li>
                                    <li><strong>Polling Hours:</strong> 7:00 AM to 4:00 PM on election day</li>
                                    <li><strong>Campaign Period:</strong> Ends 24 hours before polling</li>
                                    <li><strong>Exit Polls:</strong> Prohibited until polling closes</li>
                                </ul>
                            </div>
                        </div>
                        <h5>Prohibited Activities:</h5>
                        <ul>
                            <li><strong>Bribery:</strong> Offering money or gifts for votes</li>
                            <li><strong>Intimidation:</strong> Threatening or coercing voters</li>
                            <li><strong>False Information:</strong> Spreading misinformation about candidates</li>
                            <li><strong>Multiple Voting:</strong> Voting more than once</li>
                            <li><strong>Unauthorized Access:</strong> Entering polling stations without permission</li>
                        </ul>
                        <h5>Penalties for Violations:</h5>
                        <ul>
                            <li><strong>Voter Fraud:</strong> Up to 2 years imprisonment</li>
                            <li><strong>Campaign Violations:</strong> Fines up to Rs. 100,000</li>
                            <li><strong>Intimidation:</strong> Up to 3 years imprisonment</li>
                            <li><strong>Bribery:</strong> Up to 5 years imprisonment</li>
                        </ul>
                        <div class="alert alert-danger">
                            <strong>Legal Notice:</strong> Violation of election laws is a serious offense. Report any suspicious activities to the Election Commission or local authorities.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
.accordion-item {
    border: 1px solid var(--sl-gold);
    border-radius: 8px;
    margin-bottom: 15px;
    background: var(--sl-card);
}

.accordion-button {
    background: linear-gradient(135deg, var(--sl-maroon), #8B0000);
    color: white;
    font-weight: 600;
    border: none;
    padding: 15px 20px;
    border-radius: 8px 8px 0 0;
}

.accordion-button:not(.collapsed) {
    background: linear-gradient(135deg, var(--sl-maroon), #8B0000);
    color: white;
    box-shadow: none;
}

.accordion-button:focus {
    box-shadow: 0 0 0 0.25rem rgba(255, 215, 0, 0.25);
}

.accordion-body {
    padding: 25px;
    background: white;
    border-radius: 0 0 8px 8px;
}

.accordion-body h4 {
    color: var(--sl-maroon);
    margin-bottom: 20px;
    font-weight: 600;
}

.accordion-body h5 {
    color: var(--sl-blue);
    margin-top: 20px;
    margin-bottom: 10px;
    font-weight: 600;
}

.accordion-body ul, .accordion-body ol {
    margin-bottom: 15px;
}

.accordion-body li {
    margin-bottom: 8px;
    line-height: 1.6;
}

.alert {
    border-radius: 8px;
    border: none;
    margin-top: 20px;
}

.alert-info {
    background: rgba(13, 202, 240, 0.1);
    color: #055160;
}

.alert-warning {
    background: rgba(255, 193, 7, 0.1);
    color: #664d03;
}

.alert-success {
    background: rgba(25, 135, 84, 0.1);
    color: #0f5132;
}

.alert-danger {
    background: rgba(220, 53, 69, 0.1);
    color: #721c24;
}
</style>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> 