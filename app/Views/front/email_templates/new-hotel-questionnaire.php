<meta charset="UTF-8">
<title></title>
<body style="background: #F8F8F8">
<table style="width: 100%;font-family: Helvetica" bgcolor="#F8F8F8" border="0" cellpadding="0" cellspacing="0">
    <tr>
        <td>
            <table style="width: 600px;margin: 0 auto 100px" border="0" cellpadding="0" cellspacing="0">
                <tr>
                    <td colspan="2" style="padding: 40px 0; text-align: center">
                        <img src="https://Digitalizovano Nasledje.agency/kax_logo.png" alt="" class="img-fluid" width="149" />
                    </td>
                </tr>
                <tr>
                    <td colspan=2>
                        <table style="width: 100%" bgcolor="#FFFFFF" border="0" cellpadding="0" cellspacing="0">
                            <tr>
                                <td style="padding: 100px 100px 40px;text-align: left">
                                    <h1 style="font-size: 24px;font-weight: bold;margin-bottom: 30px;">Hotel Questionnaire form</h1>
                                    <p style="margin-bottom: 30px; font-size: 16px;">Property Name: {title}</p>
                                    <p style="margin-bottom: 30px; font-size: 16px;">Check In Date: {check_in_date}, {check_in_hours}</p>
                                    <p style="margin-bottom: 30px; font-size: 16px;">Check Out Date: {check_out_date}, {check_out_hours}</p>
                                    <p style="margin-bottom: 30px; font-size: 16px;">Late Check in/Late Check out: {late_check_in_out}</p>
                                    <p style="margin-bottom: 30px; font-size: 16px;">If Availability Poses an Issue Please Advise Suitable Alternative:<br> {issue_alternative}</p>
                                    {rooms|nl2br}
                                    <p style="margin-bottom: 30px; font-size: 16px;">Commission Percentage: {commission_percentage}</p>
                                    <p style="margin-bottom: 30px; font-size: 16px;">Any Current Construction Work: <br>{construction_work|nl2br}</p>
                                    <p style="margin-bottom: 30px; font-size: 16px;">Upgrade On Arrival: {upgrade_on_arrival}</p>
                                    <p style="margin-bottom: 30px; font-size: 16px;">Prefferd Partner Inclusion: <br>{partner_inclusion|nl2br}</p>
                                    <p style="margin-bottom: 30px; font-size: 16px;">Deposit or Guarantee Policy: <br>{deposit_policy|nl2br}</p>
                                    <p style="margin-bottom: 30px; font-size: 16px;">Cancelation Policy: <br>{cancelation_policy}</p>
                                    <p style="margin-bottom: 15px; font-size: 16px;">Notes: </p>
                                    <p style="margin-bottom: 30px; font-size: 16px;">{notes|nl2br}</p>
                                    <!-- <p style="width: 500px; border-bottom: 1px solid #E5E5E5; margin: 20px auto 20px"></p> -->
                                    <!-- <p style="margin-bottom: 30px; font-size: 14px;">For passport information, go to <a href="https://forms.kaxlifestyle.com/admin/general_travel_questionnaire/edit/{id}">admin area</a>.</p> -->
                                    <p style="width: 500px; border-bottom: 1px solid #E5E5E5; margin: 60px auto 40px"></p>
                                    <p style="font-size: 12px;color: #969696;line-height: 20px">This is an automated email. Please do not reply directly to this email</p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="padding: 40px 0;font-size: 11px;color: #888;line-height: 1;vertical-align: top">&nbsp;</td>
                </tr>
            </table>
        </td>
    </tr>
</table>