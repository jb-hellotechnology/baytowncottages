<?php
    require_once '../../../../../../../vendor/autoload.php';
    require_once '../../../../../../../secrets.php';
    
    $HTML = $API->get('HTML');
    
    $SimpleCalendar = new Simple_Calendars($API);

    $HTML     = $API->get('HTML');
    $Form     = $API->get('Form');
    $Text     = $API->get('Text');
    $Template = $API->get('Template');
    
    $Settings = $API->get('Settings');
	$defaultEmail = $Settings->get('simple_calendar_DefaultEmail')->val();
    
    $id = $_GET['id'];
	
    $booking = $SimpleCalendar->booking($id, false);
    
    if ($Form->submitted()) {  
		
      $data = $_POST;
      
      $to = $data['sendTo'];
      $subject = $data['subject'];
      $message = $data['content'];

      $unitData = $SimpleCalendar->unit($booking['unitID'], '');

      $extraHeaders = 'Cc: info@baytownholidaycottages.co.uk' . "\r\n";

      // Attach the unit file (if one is assigned) and send
      simple_calendar_send_mail($to, $subject, $message, $extraHeaders, ($unitData['unitFile'] ?? ''), $defaultEmail);

      $message = $HTML->success_message('Confirmation sent');
    	    
    }
