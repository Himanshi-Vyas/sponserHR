<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Demo Request Form</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; background-color: #f9f9f9; padding: 20px;">
    <table width="600" border="0" cellspacing="0" cellpadding="10" style="border: 1px solid #ddd; background-color: #ffffff; margin: auto;">
        <p style="color: black;">
            <strong>From:</strong> {{ $data['name'] }}
        </p>

        <p style="color: black;">
            <strong>Subject:</strong> DEMO REQUEST FORM
        </p>

        <div style="padding:5px 0;">

          <!-- User Information -->
          <p style="color: black;">
              <strong>Name:</strong> {{ $data['name'] }}
          </p>

          <p style="color: black;">
              <strong>Email:</strong> <a href="mailto:{{ $data['email'] }}">{{ $data['email'] }}</a>
          </p>

          <p style="color: black;">
              <strong>Phone:</strong> {{ $data['phone'] }}
          </p>
         
          <p style="color: black;">
              <strong>Address:</strong> {{ $data['website'] }}
          </p>
          
          <p style="color: black;">
              <strong>Detailed Description of Problem:</strong> {{ $data['description'] }}
          </p>
      </div>

            <div style="text-align: center;">
                <p style="color: black;">This e-mail was sent from a contact form on DEMO REQUEST FORM (<a href="https://globaldesign.tech/">https://globaldesign.tech/</a>)</p>
            
           </div>
    </table>
</body>
</html>
