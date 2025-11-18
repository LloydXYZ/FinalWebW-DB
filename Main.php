<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Management System - Database</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 20px; }
        .container { max-width: 1400px; margin: 0 auto; }
        .header { background: white; border-radius: 15px; padding: 30px; margin-bottom: 20px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2); }
        .header-top { margin-bottom: 25px; }
        h1 { color: #2d3748; font-size: 2.5em; margin-bottom: 10px; }
        .subtitle { color: #718096; font-size: 1.1em; margin-bottom: 20px; }
        .header-buttons { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 20px; }
        .import-btn, .archive-btn { color: white; border: none; padding: 12px 20px; border-radius: 8px; font-size: 0.95em; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: all 0.3s; white-space: nowrap; }
        .import-btn { background: #48bb78; }
        .import-btn:hover { background: #38a169; transform: translateY(-2px); }
        .archive-btn { background: #ed8936; }
        .archive-btn:hover { background: #dd6b20; transform: translateY(-2px); }
        .controls { display: flex; gap: 15px; flex-wrap: wrap; align-items: center; }
        .year-input-group { display: flex; gap: 10px; align-items: center; }
        .year-input { padding: 12px 20px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1em; width: 200px; }
        .year-add-btn { background: #48bb78; color: white; border: none; padding: 12px 20px; border-radius: 8px; cursor: pointer; transition: all 0.3s; }
        .year-display { padding: 12px 20px; border: 2px solid #4299e1; border-radius: 8px; font-size: 1em; background: #e6f2ff; color: #2b6cb0; font-weight: 600; }
        .semester-btn { padding: 12px 30px; border: none; border-radius: 8px; font-size: 1em; cursor: pointer; transition: all 0.3s; background: #4299e1; color: white; }
        .semester-btn:hover { background: #3182ce; }
        .semester-btn.active { background: #2b6cb0; }
        .search-section { background: white; padding: 20px; border-radius: 15px; margin-bottom: 20px; box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1); }
        .search-controls { display: flex; gap: 15px; align-items: center; flex-wrap: wrap; }
        .search-input { flex: 1; min-width: 250px; padding: 12px 20px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1em; }
        .btn { padding: 12px 25px; border: none; border-radius: 8px; font-size: 1em; cursor: pointer; transition: all 0.3s; }
        .btn-primary { background: #4299e1; color: white; }
        .btn-secondary { background: #ed8936; color: white; }
        .room-creation { background: white; padding: 20px; border-radius: 15px; margin-bottom: 20px; box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1); display: flex; gap: 15px; align-items: center; flex-wrap: wrap; }
        .room-input { flex: 1; min-width: 200px; padding: 12px 20px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1em; }
        .btn-create { background: #4299e1; color: white; padding: 12px 30px; }
        .action-buttons { background: white; padding: 20px; border-radius: 15px; margin-bottom: 20px; box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1); display: flex; gap: 15px; flex-wrap: wrap; }
        .btn-success { background: #48bb78; color: white; }
        .btn-info { background: #4299e1; color: white; }
        .rooms-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 20px; }
        .room-card { background: white; border-radius: 15px; padding: 20px; box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1); }
        .room-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px; border-radius: 10px; margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center; }
        .room-title { font-size: 1.3em; font-weight: bold; }
        .student-count { background: rgba(255, 255, 255, 0.3); padding: 5px 15px; border-radius: 20px; font-size: 0.9em; }
        .student-list { max-height: 400px; overflow-y: auto; }
        .student-item { background: #f7fafc; padding: 12px; margin-bottom: 10px; border-radius: 8px; border-left: 4px solid #4299e1; display: flex; justify-content: space-between; align-items: center; }
        .student-info { flex: 1; }
        .student-name { font-weight: 600; color: #2d3748; margin-bottom: 5px; }
        .student-details { color: #718096; font-size: 0.9em; }
        .remove-btn { background: #fc8181; color: white; border: none; padding: 6px 12px; border-radius: 5px; cursor: pointer; font-size: 0.85em; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 1000; align-items: center; justify-content: center; overflow-y: auto; }
        .modal.active { display: flex; }
        .modal-content { background: white; padding: 30px; border-radius: 15px; max-width: 500px; width: 90%; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3); max-height: 90vh; overflow-y: auto; margin: 20px; }
        .modal-content-large { max-width: 1000px; }
        .modal-header { font-size: 1.5em; margin-bottom: 20px; color: #2d3748; font-weight: bold; }
        .form-group { margin-bottom: 15px; }
        .form-label { display: block; margin-bottom: 5px; color: #4a5568; font-weight: 600; }
        .form-input { width: 100%; padding: 10px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1em; }
        .modal-buttons { display: flex; gap: 10px; margin-top: 20px; }
        .btn-cancel { background: #cbd5e0; color: #2d3748; }
        .empty-state { text-align: center; padding: 60px 20px; color: white; font-size: 1.2em; }
        .empty-state h2 { font-size: 2em; margin-bottom: 10px; }
        input[type="file"] { display: none; }
        .icon { width: 20px; height: 20px; }
        .archive-list { display: grid; gap: 15px; }
        .archive-item { background: #f7fafc; padding: 20px; border-radius: 10px; border-left: 4px solid #4299e1; }
        .archive-header { display: flex; justify-content: space-between; align-items: center; }
        .archive-title { font-size: 1.2em; font-weight: bold; color: #2d3748; }
        .archive-semester { color: #718096; font-size: 0.9em; margin-top: 5px; }
        .view-archive-btn { background: #4299e1; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer; }
        .archive-rooms { display: grid; gap: 15px; margin-top: 15px; }
        .archive-room { background: white; padding: 15px; border-radius: 8px; }
        .archive-room-title { font-weight: 600; color: #2d3748; margin-bottom: 10px; }
        .archive-student { padding: 8px; margin-bottom: 5px; background: #f7fafc; border-radius: 5px; font-size: 0.9em; }
        @media print {
            body * { visibility: hidden; }
            #printArea, #printArea * { visibility: visible; }
            #printArea { position: absolute; left: 0; top: 0; width: 100%; }
            @page { 
                margin: 0.5in;
                size: auto;
            }
            @page {
                margin-top: 0.5in;
                margin-bottom: 0.5in;
            }
            body {
                margin: 0;
                padding: 0;
            }
            html {
                margin: 0;
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-top">
                <h1>Room Management System 💾</h1>
                <p class="subtitle">Database-powered room and student management</p>
                <div class="header-buttons">
                    <button class="import-btn" onclick="document.getElementById('fileInput').click()">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                        Import Excel
                    </button>
                    <button class="archive-btn" onclick="showArchiveModal()">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                        Archive
                    </button>
                    <button class="import-btn" onclick="printCurrentRooms()" style="background: #5a67d8;">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                        Print
                    </button>
                    <button class="import-btn" onclick="showExportModal()" style="background: #38b2ac;">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Export
                    </button>
                </div>
                <input type="file" id="fileInput" accept=".xlsx, .xls, .csv" onchange="handleFileImport(event)">
            </div>
            <div class="controls">
                <div class="year-input-group">
                    <input type="text" class="year-input" id="academicYearInput" placeholder="e.g., 2023-2024">
                    <button class="year-add-btn" onclick="setAcademicYear()">Set Year</button>
                </div>
                <div class="year-display" id="currentYearDisplay">No Year Set</div>
                <button class="semester-btn active" onclick="setSemester('First Semester', this)">First Semester</button>
                <button class="semester-btn" onclick="setSemester('Second Semester', this)">Second Semester</button>
            </div>
        </div>
        <div class="search-section">
            <div class="search-controls">
                <input type="text" class="search-input" id="searchInput" placeholder="Search by name or course..." oninput="filterStudents()">
                <button class="btn btn-primary" onclick="filterStudents()">Search</button>
                <button class="btn btn-secondary" onclick="clearSearch()">Clear</button>
            </div>
        </div>
        <div class="room-creation">
            <input type="number" class="room-input" id="numRooms" placeholder="Number of rooms" min="1">
            <button class="btn btn-create" onclick="createRooms()">Create Rooms</button>
        </div>
        <div class="action-buttons">
            <button class="btn btn-success" onclick="showAddStudentModal()">+ Add Student</button>
            <button class="btn btn-info" onclick="showTransferModal()">Transfer Student</button>
            <button class="btn btn-secondary" onclick="archiveCurrentYear()">Archive Current Year</button>
        </div>
        <div id="roomsContainer" class="rooms-grid"></div>
        <div id="emptyState" class="empty-state">
            <h2>No Rooms Created Yet</h2>
            <p>Set an academic year and create rooms to start managing students</p>
        </div>
    </div>

    <div id="addStudentModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">Add Student</div>
            <div class="form-group"><label class="form-label">Name</label><input type="text" class="form-input" id="studentName"></div>
            <div class="form-group"><label class="form-label">Course</label><input type="text" class="form-input" id="studentCourse"></div>
            <div class="form-group"><label class="form-label">Year</label><input type="text" class="form-input" id="studentYear"></div>
            <div class="form-group"><label class="form-label">Room Number</label><input type="number" class="form-input" id="studentRoom" min="1"></div>
            <div class="modal-buttons">
                <button class="btn btn-cancel" onclick="closeAddStudentModal()">Cancel</button>
                <button class="btn btn-success" onclick="addStudent()">Add Student</button>
            </div>
        </div>
    </div>

    <div id="transferModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">Transfer Student</div>
            <div class="form-group"><label class="form-label">From Room</label><select class="form-input" id="fromRoom" onchange="loadStudentsForTransfer()"><option value="">Select Room</option></select></div>
            <div class="form-group"><label class="form-label">Select Student</label><select class="form-input" id="transferStudent"><option value="">Select Student</option></select></div>
            <div class="form-group"><label class="form-label">To Room</label><select class="form-input" id="toRoom"><option value="">Select Room</option></select></div>
            <div class="modal-buttons">
                <button class="btn btn-cancel" onclick="closeTransferModal()">Cancel</button>
                <button class="btn btn-info" onclick="transferStudent()">Transfer</button>
            </div>
        </div>
    </div>

    <div id="archiveModal" class="modal">
        <div class="modal-content modal-content-large">
            <div class="modal-header">Archived Years</div>
            <div id="archiveList" class="archive-list"></div>
            <div class="modal-buttons"><button class="btn btn-cancel" onclick="closeArchiveModal()">Close</button></div>
        </div>
    </div>

    <div id="archiveDetailsModal" class="modal">
        <div class="modal-content modal-content-large">
            <div class="modal-header" id="archiveDetailsTitle"></div>
            <div id="archiveDetailsContent"></div>
            <div class="modal-buttons"><button class="btn btn-cancel" onclick="closeArchiveDetailsModal()">Back</button></div>
        </div>
    </div>

    <div id="exportModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">Export Room to Excel</div>
            <div class="form-group">
                <label class="form-label">Select Room to Export</label>
                <select class="form-input" id="exportRoomSelect"><option value="">Select a room</option></select>
            </div>
            <div class="modal-buttons">
                <button class="btn btn-cancel" onclick="closeExportModal()">Cancel</button>
                <button class="btn btn-success" onclick="exportRoomToExcel()">Export</button>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script>
const API_URL='http://localhost/room_management/api.php';let rooms=[];let currentSemester='First Semester';let currentAcademicYear='';let archives=[];window.onload=function(){loadCurrentYear()};async function loadCurrentYear(){try{const response=await fetch(`${API_URL}?action=get_current_year`);const data=await response.json();if(data.success&&data.year){currentAcademicYear=data.year.year;currentSemester=data.year.semester;document.getElementById('currentYearDisplay').textContent=currentAcademicYear;document.querySelectorAll('.semester-btn').forEach(btn=>{btn.classList.remove('active');if(btn.textContent.trim()===currentSemester){btn.classList.add('active')}});await loadRooms()}}catch(error){console.error('Error loading current year:',error)}}async function setAcademicYear(){const year=document.getElementById('academicYearInput').value.trim();if(!year){alert('Please enter an academic year (e.g., 2023-2024)');return}try{const response=await fetch(`${API_URL}?action=set_year`,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({year,semester:currentSemester})});const data=await response.json();if(data.success){currentAcademicYear=year;document.getElementById('currentYearDisplay').textContent=currentAcademicYear;document.getElementById('academicYearInput').value='';await loadRooms();alert('Academic year set successfully!')}}catch(error){console.error('Error setting year:',error);alert('Error setting academic year')}}async function setSemester(semester,btn){currentSemester=semester;document.querySelectorAll('.semester-btn').forEach(x=>x.classList.remove('active'));btn.classList.add('active');if(currentAcademicYear){try{await fetch(`${API_URL}?action=update_semester`,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({semester})})}catch(error){console.error('Error updating semester:',error)}}}async function createRooms(){if(!currentAcademicYear){alert('Please set an academic year first!');return}const numRooms=parseInt(document.getElementById('numRooms').value);if(!numRooms||numRooms<1){alert('Please enter a valid number of rooms');return}try{const response=await fetch(`${API_URL}?action=create_rooms`,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({num_rooms:numRooms})});const data=await response.json();if(data.success){document.getElementById('numRooms').value='';await loadRooms();alert(`${numRooms} rooms created successfully!`)}}catch(error){console.error('Error creating rooms:',error);alert('Error creating rooms')}}async function loadRooms(){try{const response=await fetch(`${API_URL}?action=get_rooms`);const data=await response.json();if(data.success){rooms=data.rooms;renderRooms()}}catch(error){console.error('Error loading rooms:',error)}}function renderRooms(){const container=document.getElementById('roomsContainer');const emptyState=document.getElementById('emptyState');if(rooms.length===0){container.innerHTML='';emptyState.style.display='block';return}emptyState.style.display='none';const searchTerm=document.getElementById('searchInput').value.toLowerCase();container.innerHTML=rooms.map(room=>{const filteredStudents=room.students.filter(s=>s.name.toLowerCase().includes(searchTerm)||s.course.toLowerCase().includes(searchTerm));filteredStudents.sort((a,b)=>a.name.localeCompare(b.name));filteredStudents.forEach((s,i)=>s.number=i+1);return`<div class="room-card"><div class="room-header"><div class="room-title">${room.name}</div><div class="student-count">${filteredStudents.length} students</div></div><div class="student-list">${filteredStudents.length===0?'<p style="text-align:center;color:#a0aec0;padding:20px;">No students</p>':filteredStudents.map(s=>`<div class="student-item"><div class="student-info"><div class="student-name">${s.number?s.number+'. ':''}${s.name}</div><div class="student-details">${s.course} - Year ${s.year}</div></div><button class="remove-btn" onclick="removeStudent(${room.id}, ${s.id})">Remove</button></div>`).join('')}</div></div>`}).join('')}async function removeStudent(roomId,studentId){if(!confirm('Remove this student?'))return;try{const response=await fetch(`${API_URL}?action=remove_student`,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({room_id:roomId,student_id:studentId})});const data=await response.json();if(data.success){await loadRooms()}}catch(error){console.error('Error removing student:',error);alert('Error removing student')}}function handleFileImport(e){const file=e.target.files[0];if(!file)return;if(!currentAcademicYear){alert('Please set an academic year first!');e.target.value='';return}if(rooms.length===0){alert('Please create rooms first!');e.target.value='';return}const fileName=file.name.toLowerCase();const reader=new FileReader();reader.onload=async function(ev){try{let students=[];if(fileName.endsWith('.csv')){const text=ev.target.result;const lines=text.split(/\r?\n/).filter(l=>l.trim());if(lines.length<2){alert('CSV file appears empty');e.target.value='';return}const headers=lines[0].split(',').map(x=>x.trim().replace(/['"]/g,''));const nameIdx=headers.findIndex(x=>x.toLowerCase().includes('name'));const courseIdx=headers.findIndex(x=>x.toLowerCase().includes('course'));const yearIdx=headers.findIndex(x=>x.toLowerCase().includes('year'));if(nameIdx===-1){alert('Could not find "Name" column');e.target.value='';return}for(let i=1;i<lines.length;i++){if(!lines[i].trim())continue;const values=lines[i].split(',').map(x=>x.trim().replace(/['"]/g,''));if(values[nameIdx]&&values[nameIdx].trim()){students.push({tempId:Date.now()+i,name:values[nameIdx].trim(),course:courseIdx!==-1?(values[courseIdx]||'N/A').trim():'N/A',year:yearIdx!==-1?String(values[yearIdx]||'1').trim():'1'})}}}else{const data=new Uint8Array(ev.target.result);const workbook=XLSX.read(data,{type:'array'});const worksheet=workbook.Sheets[workbook.SheetNames[0]];const jsonData=XLSX.utils.sheet_to_json(worksheet,{defval:'',raw:false,header:1});if(jsonData.length<2){alert('Excel file appears empty');e.target.value='';return}const headers=jsonData[0].map(x=>String(x||'').trim());const nameIdx=headers.findIndex(x=>x.toLowerCase().includes('name'));const courseIdx=headers.findIndex(x=>x.toLowerCase().includes('course'));const yearIdx=headers.findIndex(x=>x.toLowerCase().includes('year'));if(nameIdx===-1){alert('Could not find "Name" column');e.target.value='';return}for(let i=1;i<jsonData.length;i++){const row=jsonData[i];if(!row||row.length===0)continue;const name=String(row[nameIdx]||'').trim();if(name){students.push({tempId:Date.now()+i,name:name,course:courseIdx!==-1?String(row[courseIdx]||'N/A').trim():'N/A',year:yearIdx!==-1?String(row[yearIdx]||'1').trim():'1'})}}}if(students.length===0){alert('No valid student data found');e.target.value='';return}await distributeStudentsToDatabase(students)}catch(err){console.error('Import error:',err);alert('Error: '+err.message)}};if(fileName.endsWith('.csv')){reader.readAsText(file)}else{reader.readAsArrayBuffer(file)}e.target.value=''}async function distributeStudentsToDatabase(students){const MAX_STUDENTS_PER_ROOM=60;const groups={};students.forEach(s=>{const key=`${s.course}_Year${s.year}`;if(!groups[key]){groups[key]={course:s.course,year:s.year,students:[]}}groups[key].students.push(s)});const groupsArray=Object.values(groups);groupsArray.sort((a,b)=>b.students.length-a.students.length);let roomOrder=[];for(let i=0;i<rooms.length;i++){roomOrder.push(i)}for(let i=roomOrder.length-1;i>0;i--){const j=Math.floor(Math.random()*(i+1));[roomOrder[i],roomOrder[j]]=[roomOrder[j],roomOrder[i]]}let roomOrderIdx=0;const studentsToInsert={};const roomAssignments=[];groupsArray.forEach(group=>{for(let i=group.students.length-1;i>0;i--){const j=Math.floor(Math.random()*(i+1));[group.students[i],group.students[j]]=[group.students[j],group.students[i]]}if(group.students.length<=MAX_STUDENTS_PER_ROOM){if(roomOrderIdx<roomOrder.length){const actualRoomIdx=roomOrder[roomOrderIdx];const roomId=rooms[actualRoomIdx].id;group.students.forEach((s,idx)=>{studentsToInsert[s.tempId]=s;roomAssignments.push({room_id:roomId,temp_student_id:s.tempId,student_number:idx+1})});roomOrderIdx++}}else{const roomsNeeded=Math.ceil(group.students.length/MAX_STUDENTS_PER_ROOM);const studentsPerRoom=Math.ceil(group.students.length/roomsNeeded);let studentIdx=0;for(let i=0;i<roomsNeeded&&roomOrderIdx<roomOrder.length&&studentIdx<group.students.length;i++){const actualRoomIdx=roomOrder[roomOrderIdx];const roomId=rooms[actualRoomIdx].id;const chunk=group.students.slice(studentIdx,studentIdx+studentsPerRoom);chunk.forEach((s,idx)=>{studentsToInsert[s.tempId]=s;roomAssignments.push({room_id:roomId,temp_student_id:s.tempId,student_number:idx+1})});studentIdx+=studentsPerRoom;roomOrderIdx++}}});try{const response=await fetch(`${API_URL}?action=import_students`,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({students:studentsToInsert,room_assignments:roomAssignments})});const data=await response.json();if(data.success){await loadRooms();let summary=`✅ Import Complete!\n\n📊 Statistics:\n• Total Students: ${students.length}\n• Course-Year Groups: ${groupsArray.length}\n• Rooms: ${rooms.length}\n\n🏫 Room Distribution:\n`;rooms.forEach((r,i)=>{if(r.students&&r.students.length>0){const s=r.students[0];const warning=r.students.length>MAX_STUDENTS_PER_ROOM?' ⚠️ OVER CAPACITY':'';summary+=`Room ${i+1}: ${s.course} Year ${s.year} → ${r.students.length} students${warning}\n`}});summary+=`\n✔ Data saved to database permanently!`;alert(summary)}}catch(error){console.error('Error importing students:',error);alert('Error importing students to database')}}function showAddStudentModal(){if(!currentAcademicYear){alert('Please set an academic year first!');return}if(rooms.length===0){alert('Please create rooms first!');return}document.getElementById('addStudentModal').classList.add('active')}function closeAddStudentModal(){document.getElementById('addStudentModal').classList.remove('active');document.getElementById('studentName').value='';document.getElementById('studentCourse').value='';document.getElementById('studentYear').value='';document.getElementById('studentRoom').value=''}async function addStudent(){const name=document.getElementById('studentName').value.trim();const course=document.getElementById('studentCourse').value.trim();const year=document.getElementById('studentYear').value.trim();const roomNumber=parseInt(document.getElementById('studentRoom').value);if(!name||!course||!year||!roomNumber){alert('Please fill all fields');return}const room=rooms.find(r=>r.room_number===roomNumber);if(!room){alert('Invalid room number');return}try{const response=await fetch(`${API_URL}?action=add_student`,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({name:name,course:course,year:year,room_id:room.id})});const data=await response.json();if(data.success){closeAddStudentModal();await loadRooms();alert('Student added successfully!')}}catch(error){console.error('Error adding student:',error);alert('Error adding student')}}function showTransferModal(){if(!currentAcademicYear){alert('Please set an academic year first!');return}if(rooms.length===0){alert('Please create rooms first!');return}const fromRoom=document.getElementById('fromRoom');const toRoom=document.getElementById('toRoom');const options=rooms.map(r=>`<option value="${r.id}">${r.name}</option>`).join('');fromRoom.innerHTML='<option value="">Select Room</option>'+options;toRoom.innerHTML='<option value="">Select Room</option>'+options;document.getElementById('transferStudent').innerHTML='<option value="">Select Student</option>';document.getElementById('transferModal').classList.add('active')}function closeTransferModal(){document.getElementById('transferModal').classList.remove('active')}function loadStudentsForTransfer(){const roomId=parseInt(document.getElementById('fromRoom').value);const studentSelect=document.getElementById('transferStudent');if(!roomId){studentSelect.innerHTML='<option value="">Select Student</option>';return}const room=rooms.find(r=>r.id===roomId);const options=room.students.map(s=>`<option value="${s.id}">${s.name} - ${s.course}</option>`).join('');studentSelect.innerHTML='<option value="">Select Student</option>'+options}async function transferStudent(){const fromRoomId=parseInt(document.getElementById('fromRoom').value);const toRoomId=parseInt(document.getElementById('toRoom').value);const studentId=parseInt(document.getElementById('transferStudent').value);if(!fromRoomId||!toRoomId||!studentId){alert('Please fill all fields');return}if(fromRoomId===toRoomId){alert('Cannot transfer to the same room');return}try{const response=await fetch(`${API_URL}?action=transfer_student`,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({from_room_id:fromRoomId,to_room_id:toRoomId,student_id:studentId})});const data=await response.json();if(data.success){closeTransferModal();await loadRooms();alert('Student transferred successfully!')}}catch(error){console.error('Error transferring student:',error);alert('Error transferring student')}}function filterStudents(){renderRooms()}function clearSearch(){document.getElementById('searchInput').value='';renderRooms()}async function archiveCurrentYear(){if(!currentAcademicYear){alert('No academic year is set!');return}if(rooms.length===0){alert('No rooms to archive!');return}if(!confirm(`Archive ${currentAcademicYear} - ${currentSemester}?\n\nThis will clear all current rooms and students.`))return;try{const response=await fetch(`${API_URL}?action=archive_year`,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({})});const data=await response.json();if(data.success){await fetch(`${API_URL}?action=delete_rooms`,{method:'POST'});alert('Year archived successfully! All rooms cleared.');rooms=[];renderRooms()}}catch(error){console.error('Error archiving year:',error);alert('Error archiving year')}}async function showArchiveModal(){try{const response=await fetch(`${API_URL}?action=get_archives`);const data=await response.json();if(data.success){archives=data.archives;if(archives.length===0){alert('No archived years available!');return}renderArchiveList();document.getElementById('archiveModal').classList.add('active')}}catch(error){console.error('Error loading archives:',error);alert('Error loading archives')}}function renderArchiveList(){const archiveList=document.getElementById('archiveList');archiveList.innerHTML=archives.map((archive,index)=>`<div class="archive-item"><div class="archive-header"><div><div class="archive-title">${archive.year}</div><div class="archive-semester">${archive.semester}</div><div style="color:#a0aec0;font-size:0.85em;margin-top:3px;">Archived: ${archive.archivedDate}</div></div><button class="view-archive-btn" onclick="viewArchiveDetails(${index})">View Details</button></div></div>`).join('')}function closeArchiveModal(){document.getElementById('archiveModal').classList.remove('active')}function viewArchiveDetails(index){const archive=archives[index];document.getElementById('archiveDetailsTitle').textContent=`${archive.year} - ${archive.semester}`;const content=document.getElementById('archiveDetailsContent');content.innerHTML=`<div class="archive-rooms">${archive.rooms.map(room=>`<div class="archive-room"><div class="archive-room-title">${room.name} (${room.students.length} students)</div>${room.students.length===0?'<p style="color:#a0aec0;">No students</p>':room.students.map(s=>`<div class="archive-student"><strong>${s.number?s.number+'. ':''}${s.name}</strong> - ${s.course} (Year ${s.year})</div>`).join('')}</div>`).join('')}</div>`;closeArchiveModal();document.getElementById('archiveDetailsModal').classList.add('active')}function closeArchiveDetailsModal(){document.getElementById('archiveDetailsModal').classList.remove('active');document.getElementById('archiveModal').classList.add('active')}function showExportModal(){if(!currentAcademicYear){alert('Please set an academic year first!');return}if(rooms.length===0){alert('No rooms to export!');return}const select=document.getElementById('exportRoomSelect');select.innerHTML='<option value="">Select a room</option>'+rooms.map((r,i)=>`<option value="${i}">${r.name} (${r.students.length} students)</option>`).join('');document.getElementById('exportModal').classList.add('active')}function closeExportModal(){document.getElementById('exportModal').classList.remove('active')}function exportRoomToExcel(){const roomIndex=document.getElementById('exportRoomSelect').value;if(roomIndex===''){alert('Please select a room to export');return}const room=rooms[parseInt(roomIndex)];if(!room||room.students.length===0){alert('Selected room has no students');return}let csvContent='';csvContent+=`ROOM ${room.room_number}\n\n`;csvContent+='No.,Name,Course,Year\n';room.students.forEach((student,index)=>{csvContent+=`${index+1},"${student.name}","${student.course}","${student.year}"\n`});const blob=new Blob([csvContent],{type:'text/csv;charset=utf-8;'});const link=document.createElement('a');const url=URL.createObjectURL(blob);link.setAttribute('href',url);link.setAttribute('download',`Room_${room.room_number}_${currentAcademicYear.replace(/[^a-zA-Z0-9]/g,'_')}.csv`);link.style.visibility='hidden';document.body.appendChild(link);link.click();document.body.removeChild(link);closeExportModal();alert(`Room ${room.room_number} exported successfully!\n${room.students.length} students exported.`)}function printCurrentRooms(){if(!currentAcademicYear){alert('No academic year is set!');return}if(rooms.length===0){alert('No rooms to print!');return}let printContent=`<div id="printArea" style="padding:20px;font-family:Arial,sans-serif;"><style>@media print{@page{margin:0.5in;}body{margin:0;padding:0;}}</style><h1 style="text-align:center;margin-bottom:30px;color:#2d3748;">${currentAcademicYear} - ${currentSemester}</h1>`;rooms.forEach(r=>{const sortedStudents=[...r.students].sort((a,b)=>a.name.localeCompare(b.name));sortedStudents.forEach((s,i)=>s.number=i+1);printContent+=`<div style="page-break-inside:avoid;margin-bottom:30px;"><h2 style="background:#667eea;color:white;padding:12px;border-radius:5px;font-size:1.2em;margin-bottom:15px;">${r.name} - ${sortedStudents.length} Student${sortedStudents.length!==1?'s':''}</h2><table style="width:100%;border-collapse:collapse;"><thead><tr style="background:#f0f0f0;"><th style="border:1px solid #ddd;padding:10px;text-align:left;font-weight:600;color:#2d3748;">No.</th><th style="border:1px solid #ddd;padding:10px;text-align:left;font-weight:600;color:#2d3748;">Name</th><th style="border:1px solid #ddd;padding:10px;text-align:left;font-weight:600;color:#2d3748;">Course</th><th style="border:1px solid #ddd;padding:10px;text-align:left;font-weight:600;color:#2d3748;">Year</th></tr></thead><tbody>`;if(sortedStudents.length===0){printContent+=`<tr><td colspan="4" style="border:1px solid #ddd;padding:10px;text-align:center;color:#999;">No students</td></tr>`}else{sortedStudents.forEach((s,idx)=>{printContent+=`<tr><td style="border:1px solid #ddd;padding:10px;color:#2d3748;">${idx+1}</td><td style="border:1px solid #ddd;padding:10px;color:#2d3748;">${s.name}</td><td style="border:1px solid #ddd;padding:10px;color:#2d3748;">${s.course}</td><td style="border:1px solid #ddd;padding:10px;color:#2d3748;">${s.year}</td></tr>`})}printContent+=`</tbody></table></div>`});printContent+=`</div>`;const existingPrintArea=document.getElementById('printArea');if(existingPrintArea)existingPrintArea.remove();document.body.insertAdjacentHTML('beforeend',printContent);window.print();setTimeout(()=>{const printArea=document.getElementById('printArea');if(printArea)printArea.remove()},100)}
    </script>
</body>
</html>