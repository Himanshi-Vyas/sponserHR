<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Contact Request Form</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; background-color: #f9f9f9; padding: 20px;">
    <table width="600" border="0" cellspacing="0" cellpadding="10" style="border: 1px solid #ddd; background-color: #ffffff; margin: auto;">
        <p style="color: black;">
            <strong>From:</strong> {{ $data['l_name'] }}
        </p>

        <p style="color: black;">
            <strong>Subject:</strong> GENERAL CONTACT FORM
        </p>

        <div style="padding:5px 0;">

            <!-- User Information -->
          <p style="color: black;">
              <strong>Subject of enquiry:</strong> {{ $data['f_name'] }}
          </p>

          <!-- User Information -->
          <p style="color: black;">
              <strong>Name:</strong> {{ $data['l_name'] }}
          </p>
          <p style="color: black;">
              <strong>Email:</strong> <a href="mailto:{{ $data['email'] }}">{{ $data['email'] }}</a>
          </p>
          <p style="color: black;">
              <strong>Detailed Description of Problem:</strong> {{ $data['comment'] }}
          </p>
          
        </div>

            <div style="text-align: center;">
                <p style="color: black;">This e-mail was sent from a contact form. (<a href="https://globaldesign.tech/">https://globaldesign.tech/</a>)</p>
            
           </div>
    </table>
</body>
</html>
