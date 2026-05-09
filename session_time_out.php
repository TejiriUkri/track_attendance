<script type="text/javascript">
        var gk_isXlsx = false;
        var gk_xlsxFileLookup = {};
        var gk_fileData = {};
        function filledCell(cell) {
          return cell !== '' && cell != null;
        }
        function loadFileData(filename) {
        if (gk_isXlsx && gk_xlsxFileLookup[filename]) {
            try {
                var workbook = XLSX.read(gk_fileData[filename], { type: 'base64' });
                var firstSheetName = workbook.SheetNames[0];
                var worksheet = workbook.Sheets[firstSheetName];

                // Convert sheet to JSON to filter blank rows
                var jsonData = XLSX.utils.sheet_to_json(worksheet, { header: 1, blankrows: false, defval: '' });
                // Filter out blank rows (rows where all cells are empty, null, or undefined)
                var filteredData = jsonData.filter(row => row.some(filledCell));

                // Heuristic to find the header row by ignoring rows with fewer filled cells than the next row
                var headerRowIndex = filteredData.findIndex((row, index) =>
                  row.filter(filledCell).length >= filteredData[index + 1]?.filter(filledCell).length
                );
                // Fallback
                if (headerRowIndex === -1 || headerRowIndex > 25) {
                  headerRowIndex = 0;
                }

                // Convert filtered JSON back to CSV
                var csv = XLSX.utils.aoa_to_sheet(filteredData.slice(headerRowIndex)); // Create a new sheet from filtered array of arrays
                csv = XLSX.utils.sheet_to_csv(csv, { header: 1 });
                return csv;
            } catch (e) {
                console.error(e);
                return "";
            }
        }
        return gk_fileData[filename] || "";
        }
        </script><!DOCTYPE html>
<html lang="en">
<head>
    <title>Session Timeout</title>
    <style type="text/css">
        .centered {
            margin-top: 100px;
            padding: 5px 5px;
        }  

        .reset {
            font-size:16px;
            text-shadow: 1px 1px 1px 10px #000;
            color: #fff;
            background-color: #003679;
            padding: 6px 6px 4px 6px;
            border-radius: 3px;
            text-decoration: none; 
        }
        .reset:hover {
            text-decoration: none;
            color: #fff;
            background-color: #ffbb38;
        }
    </style>
</head>
<body>
    <div class="bg-gray">
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-12">
                    <div align="center" class="centered">
                        <div class="alert alert-danger alert-dismissible">
                            <h3>
                                <span class="glyphicon glyphicon-warning-sign"></span><br><h3> Access denied</h3>
                                <h4 class="text-dark">Oops! Sorry the session has timed out after 15 minutes delay of password creation! try again. </h4>
                                <div class="mt-5">
                                    <a href="setup" class="reset">Try Again</a>
                                </div>
                            </h3>
                        </div>  
                    </div>
                </div>    
            </div>
        </div>
    </div>
</body>
</html>