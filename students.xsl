<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
<xsl:output method="html" indent="yes" encoding="UTF-8"/>

<xsl:template match="/">
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <title>University Student Academic Records - XML Document Viewer</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
            margin: 0;
            padding: 40px 20px;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -2px rgba(0,0,0,0.1);
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }
        .header {
            background: linear-gradient(135deg, #1e3a8a 0%, #172554 100%);
            color: #ffffff;
            padding: 30px;
        }
        .header h1 {
            margin: 0;
            font-size: 1.6rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .header p {
            margin: 8px 0 0;
            color: #bfdbfe;
            font-size: 0.95rem;
        }
        .meta-bar {
            background: #eff6ff;
            border-bottom: 1px solid #bfdbfe;
            padding: 12px 30px;
            font-size: 0.88rem;
            color: #1e40af;
            display: flex;
            justify-content: space-between;
        }
        .table-wrap {
            padding: 24px 30px;
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.92rem;
        }
        th {
            background-color: #f1f5f9;
            color: #334155;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.78rem;
            letter-spacing: 0.5px;
            padding: 12px 16px;
            border-bottom: 2px solid #cbd5e1;
            text-align: left;
        }
        td {
            padding: 12px 16px;
            border-bottom: 1px solid #e2e8f0;
        }
        tr:hover td {
            background-color: #f8fafc;
        }
        .reg-badge {
            background: #e0f2fe;
            color: #0369a1;
            font-family: monospace;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 4px;
        }
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        .footer {
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 16px 30px;
            font-size: 0.84rem;
            color: #64748b;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>University Student Information &amp; Academic Management</h1>
            <p>XML Document Representation &bull; Module 4 XML Implementation</p>
        </div>

        <div class="meta-bar">
            <span><strong>Root Element:</strong> &lt;university_students&gt;</span>
            <span><strong>Total Records:</strong> <xsl:value-of select="count(/university_students/student)"/></span>
            <span><strong>Generated:</strong> <xsl:value-of select="/university_students/@generated_at"/></span>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Register Number</th>
                        <th>Student Name</th>
                        <th>Course</th>
                        <th>Semester</th>
                        <th>Email ID</th>
                        <th>Contact Number</th>
                        <th>CGPA</th>
                    </tr>
                </thead>
                <tbody>
                    <xsl:for-each select="/university_students/student">
                        <tr>
                            <td><span class="reg-badge"><xsl:value-of select="register_number"/></span></td>
                            <td><strong><xsl:value-of select="name"/></strong></td>
                            <td><xsl:value-of select="course"/></td>
                            <td><span class="badge"><xsl:value-of select="semester"/></span></td>
                            <td><xsl:value-of select="email"/></td>
                            <td><xsl:value-of select="contact_number"/></td>
                            <td><strong><xsl:value-of select="cgpa"/></strong></td>
                        </tr>
                    </xsl:for-each>
                </tbody>
            </table>
        </div>

        <div class="footer">
            Rendered automatically via XSL Transformation (students.xsl) &bull; Bachelor of Computer Applications (BCA) Project
        </div>
    </div>
</body>
</html>
</xsl:template>
</xsl:stylesheet>
