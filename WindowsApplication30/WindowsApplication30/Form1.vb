Public Class Form1

    Private Sub Button1_Click(ByVal sender As System.Object, ByVal e As System.EventArgs) Handles Button1.Click
        Dim login = Me.Login_uwasTableAdapter1.UserPasstring(TextBox1.Text, TextBox2.Text)
        If login Is Nothing Then
            MsgBox("Periksa Kembali")
        Else
            MsgBox("login Berhasil")
            Form2.Show()
        End If
    End Sub
End Class
