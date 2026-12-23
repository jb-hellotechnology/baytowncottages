<?php
    
    $HTML = $API->get('HTML');
    
    $SimpleCalendar = new Simple_Calendars($API);

    $HTML     = $API->get('HTML');
    $Form     = $API->get('Form');
    $Text     = $API->get('Text');
    
    $id = $_GET['id'];
	
    $unit = $SimpleCalendar->unit($id, false);
    
    if ($Form->submitted()) {

		$data = $_POST;

		// Handle the optional file upload against the unit
		if (isset($_FILES['unitFile']) && is_uploaded_file($_FILES['unitFile']['tmp_name']) && $_FILES['unitFile']['error'] === UPLOAD_ERR_OK) {

			$destDir = PERCH_RESFILEPATH.DIRECTORY_SEPARATOR.'unit_files';
			if (!is_dir($destDir)) { @mkdir($destDir, 0755, true); }

			$ext      = strtolower(pathinfo($_FILES['unitFile']['name'], PATHINFO_EXTENSION));
			$safeBase = preg_replace('/[^A-Za-z0-9_-]+/', '-', pathinfo($_FILES['unitFile']['name'], PATHINFO_FILENAME));
			$filename = trim($safeBase, '-').'-'.time().($ext ? '.'.$ext : '');

			if (move_uploaded_file($_FILES['unitFile']['tmp_name'], $destDir.DIRECTORY_SEPARATOR.$filename)) {
				$data['unitFile'] = PERCH_RESPATH.'/unit_files/'.$filename;
			} else {
				$data['unitFile'] = $unit['unitFile'] ?? '';
			}

		} elseif (isset($_POST['unitFile_remove']) && $_POST['unitFile_remove'] == '1') {
			// User ticked "remove file"
			$data['unitFile'] = '';
		} else {
			// No new upload — keep whatever was already stored
			$data['unitFile'] = $unit['unitFile'] ?? '';
		}

		$SimpleCalendar->unitUpdate($data);
		$message = $HTML->success_message('Unit updated');

    }
            
    // Install only if $things is false. 
    // This will run the code in activate.php so should only ever happen on first run - silently installing the app.
    if ($unit == false) {

        $message = $HTML->warning_message('Could not find that unit');        

    }
