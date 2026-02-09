<Global.Microsoft.VisualBasic.CompilerServices.DesignerGenerated()> _
Partial Class Form2
    Inherits System.Windows.Forms.Form

    'Form overrides dispose to clean up the component list.
    <System.Diagnostics.DebuggerNonUserCode()> _
    Protected Overrides Sub Dispose(ByVal disposing As Boolean)
        Try
            If disposing AndAlso components IsNot Nothing Then
                components.Dispose()
            End If
        Finally
            MyBase.Dispose(disposing)
        End Try
    End Sub

    'Required by the Windows Form Designer
    Private components As System.ComponentModel.IContainer

    'NOTE: The following procedure is required by the Windows Form Designer
    'It can be modified using the Windows Form Designer.  
    'Do not modify it using the code editor.
    <System.Diagnostics.DebuggerStepThrough()> _
    Private Sub InitializeComponent()
        Me.MenuStrip1 = New System.Windows.Forms.MenuStrip()
        Me.DATAPEMBELIToolStripMenuItem = New System.Windows.Forms.ToolStripMenuItem()
        Me.DETAILPEMESANANToolStripMenuItem = New System.Windows.Forms.ToolStripMenuItem()
        Me.DATAPEREKORToolStripMenuItem = New System.Windows.Forms.ToolStripMenuItem()
        Me.METODEPEMBAYARANToolStripMenuItem = New System.Windows.Forms.ToolStripMenuItem()
        Me.EXITToolStripMenuItem = New System.Windows.Forms.ToolStripMenuItem()
        Me.MenuStrip1.SuspendLayout()
        Me.SuspendLayout()
        '
        'MenuStrip1
        '
        Me.MenuStrip1.Items.AddRange(New System.Windows.Forms.ToolStripItem() {Me.DATAPEMBELIToolStripMenuItem, Me.DETAILPEMESANANToolStripMenuItem, Me.DATAPEREKORToolStripMenuItem, Me.METODEPEMBAYARANToolStripMenuItem, Me.EXITToolStripMenuItem})
        Me.MenuStrip1.Location = New System.Drawing.Point(0, 0)
        Me.MenuStrip1.Name = "MenuStrip1"
        Me.MenuStrip1.Size = New System.Drawing.Size(1019, 33)
        Me.MenuStrip1.TabIndex = 0
        Me.MenuStrip1.Text = "MenuStrip1"
        '
        'DATAPEMBELIToolStripMenuItem
        '
        Me.DATAPEMBELIToolStripMenuItem.Name = "DATAPEMBELIToolStripMenuItem"
        Me.DATAPEMBELIToolStripMenuItem.Size = New System.Drawing.Size(140, 29)
        Me.DATAPEMBELIToolStripMenuItem.Text = "DATA PEMBELI"
        '
        'DETAILPEMESANANToolStripMenuItem
        '
        Me.DETAILPEMESANANToolStripMenuItem.Name = "DETAILPEMESANANToolStripMenuItem"
        Me.DETAILPEMESANANToolStripMenuItem.Size = New System.Drawing.Size(188, 29)
        Me.DETAILPEMESANANToolStripMenuItem.Text = "DETAIL PEMESANAN"
        '
        'DATAPEREKORToolStripMenuItem
        '
        Me.DATAPEREKORToolStripMenuItem.Name = "DATAPEREKORToolStripMenuItem"
        Me.DATAPEREKORToolStripMenuItem.Size = New System.Drawing.Size(146, 29)
        Me.DATAPEREKORToolStripMenuItem.Text = "DATA PEREKOR"
        '
        'METODEPEMBAYARANToolStripMenuItem
        '
        Me.METODEPEMBAYARANToolStripMenuItem.Name = "METODEPEMBAYARANToolStripMenuItem"
        Me.METODEPEMBAYARANToolStripMenuItem.Size = New System.Drawing.Size(211, 29)
        Me.METODEPEMBAYARANToolStripMenuItem.Text = "METODE PEMBAYARAN"
        '
        'EXITToolStripMenuItem
        '
        Me.EXITToolStripMenuItem.Name = "EXITToolStripMenuItem"
        Me.EXITToolStripMenuItem.Size = New System.Drawing.Size(58, 29)
        Me.EXITToolStripMenuItem.Text = "EXIT"
        '
        'Form2
        '
        Me.AutoScaleDimensions = New System.Drawing.SizeF(9.0!, 20.0!)
        Me.AutoScaleMode = System.Windows.Forms.AutoScaleMode.Font
        Me.ClientSize = New System.Drawing.Size(1019, 512)
        Me.Controls.Add(Me.MenuStrip1)
        Me.MainMenuStrip = Me.MenuStrip1
        Me.Name = "Form2"
        Me.Text = "Form2"
        Me.MenuStrip1.ResumeLayout(False)
        Me.MenuStrip1.PerformLayout()
        Me.ResumeLayout(False)
        Me.PerformLayout()

    End Sub
    Friend WithEvents MenuStrip1 As System.Windows.Forms.MenuStrip
    Friend WithEvents DATAPEMBELIToolStripMenuItem As System.Windows.Forms.ToolStripMenuItem
    Friend WithEvents DETAILPEMESANANToolStripMenuItem As System.Windows.Forms.ToolStripMenuItem
    Friend WithEvents DATAPEREKORToolStripMenuItem As System.Windows.Forms.ToolStripMenuItem
    Friend WithEvents METODEPEMBAYARANToolStripMenuItem As System.Windows.Forms.ToolStripMenuItem
    Friend WithEvents EXITToolStripMenuItem As System.Windows.Forms.ToolStripMenuItem
End Class
