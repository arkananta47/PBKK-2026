
using System;
using System.Collections.Generic;
using System.Linq;
using System.Windows;
using System.Windows.Controls;
using StudentRegistration.Models;
using StudentRegistration.Services;

namespace StudentRegistration;

public partial class MainWindow : Window
{
    private readonly StudentService _studentService = new();
    private List<Student> _students = new();
    private int? _selectedStudentId;

    public MainWindow()
    {
        InitializeComponent();
        LoadStudents();
    }

    private void LoadStudents()
    {
        try
        {
            _students = _studentService.GetAllStudents();
            ApplySearch();
        }
        catch (Exception ex)
        {
            MessageBox.Show(
                "Gagal mengambil data mahasiswa.\n\n" + ex.Message,
                "Database Error",
                MessageBoxButton.OK,
                MessageBoxImage.Error);
        }
    }

    private void ApplySearch()
    {
        string keyword = SearchBox.Text.Trim();

        var filteredStudents = _students
            .Where(s =>
                s.NIM.Contains(keyword, StringComparison.OrdinalIgnoreCase) ||
                s.Name.Contains(keyword, StringComparison.OrdinalIgnoreCase))
            .ToList();

        StudentGrid.ItemsSource = filteredStudents;
    }

    private Student GetStudentFromForm()
    {
        return new Student
        {
            NIM = NimBox.Text.Trim(),
            Name = NameBox.Text.Trim(),
            Email = EmailBox.Text.Trim(),
            Phone = string.IsNullOrWhiteSpace(PhoneBox.Text)
                ? null : PhoneBox.Text.Trim(),
            Gender = (GenderBox.SelectedItem as ComboBoxItem)?.Content?.ToString(),
            BirthDate = BirthDatePicker.SelectedDate,
            Address = string.IsNullOrWhiteSpace(AddressBox.Text)
                ? null : AddressBox.Text.Trim()
        };
    }

    private bool ValidateForm()
    {
        if (string.IsNullOrWhiteSpace(NimBox.Text) ||
            string.IsNullOrWhiteSpace(NameBox.Text) ||
            string.IsNullOrWhiteSpace(EmailBox.Text))
        {
            MessageBox.Show(
                "NIM, Nama, dan Email wajib diisi.",
                "Validasi",
                MessageBoxButton.OK,
                MessageBoxImage.Warning);
            return false;
        }

        if (!EmailBox.Text.Trim().Contains('@'))
        {
            MessageBox.Show(
                "Format email tidak valid.",
                "Validasi",
                MessageBoxButton.OK,
                MessageBoxImage.Warning);
            return false;
        }

        return true;
    }

    private void SaveButton_Click(object sender, RoutedEventArgs e)
    {
        if (!ValidateForm())
            return;

        try
        {
            Student student = GetStudentFromForm();
            _studentService.AddStudent(student);

            MessageBox.Show(
                "Data mahasiswa berhasil ditambahkan.",
                "Berhasil",
                MessageBoxButton.OK,
                MessageBoxImage.Information);

            ResetForm();
            LoadStudents();
        }
        catch (Exception ex)
        {
            MessageBox.Show(
                "Gagal menambahkan data.\n\n" + ex.Message,
                "Database Error",
                MessageBoxButton.OK,
                MessageBoxImage.Error);
        }
    }

    private void UpdateButton_Click(object sender, RoutedEventArgs e)
    {
        if (_selectedStudentId == null)
        {
            MessageBox.Show(
                "Pilih data mahasiswa dari tabel terlebih dahulu.",
                "Informasi",
                MessageBoxButton.OK,
                MessageBoxImage.Information);
            return;
        }

        if (!ValidateForm())
            return;

        try
        {
            Student student = GetStudentFromForm();
            student.Id = _selectedStudentId.Value;

            _studentService.UpdateStudent(student);

            MessageBox.Show(
                "Data mahasiswa berhasil diperbarui.",
                "Berhasil",
                MessageBoxButton.OK,
                MessageBoxImage.Information);

            ResetForm();
            LoadStudents();
        }
        catch (Exception ex)
        {
            MessageBox.Show(
                "Gagal memperbarui data.\n\n" + ex.Message,
                "Database Error",
                MessageBoxButton.OK,
                MessageBoxImage.Error);
        }
    }

    private void DeleteButton_Click(object sender, RoutedEventArgs e)
    {
        if (_selectedStudentId == null)
        {
            MessageBox.Show(
                "Pilih data mahasiswa yang ingin dihapus.",
                "Informasi",
                MessageBoxButton.OK,
                MessageBoxImage.Information);
            return;
        }

        MessageBoxResult result = MessageBox.Show(
            "Apakah kamu yakin ingin menghapus data mahasiswa ini?",
            "Konfirmasi Hapus",
            MessageBoxButton.YesNo,
            MessageBoxImage.Question);

        if (result != MessageBoxResult.Yes)
            return;

        try
        {
            _studentService.DeleteStudent(_selectedStudentId.Value);

            MessageBox.Show(
                "Data mahasiswa berhasil dihapus.",
                "Berhasil",
                MessageBoxButton.OK,
                MessageBoxImage.Information);

            ResetForm();
            LoadStudents();
        }
        catch (Exception ex)
        {
            MessageBox.Show(
                "Gagal menghapus data.\n\n" + ex.Message,
                "Database Error",
                MessageBoxButton.OK,
                MessageBoxImage.Error);
        }
    }

    private void StudentGrid_SelectionChanged(
        object sender,
        SelectionChangedEventArgs e)
    {
        if (StudentGrid.SelectedItem is not Student student)
            return;

        _selectedStudentId = student.Id;

        NimBox.Text = student.NIM;
        NameBox.Text = student.Name;
        EmailBox.Text = student.Email;
        PhoneBox.Text = student.Phone ?? "";
        AddressBox.Text = student.Address ?? "";

        GenderBox.SelectedIndex = student.Gender switch
        {
            "Laki-laki" => 0,
            "Perempuan" => 1,
            _ => -1
        };

        BirthDatePicker.SelectedDate = student.BirthDate;
    }

    private void SearchBox_TextChanged(
        object sender,
        TextChangedEventArgs e)
    {
        if (StudentGrid == null || SearchBox == null)
            return;

        ApplySearch();
    }

    private void ResetButton_Click(object sender, RoutedEventArgs e)
    {
        ResetForm();
    }

    private void ResetForm()
    {
        _selectedStudentId = null;

        NimBox.Clear();
        NameBox.Clear();
        EmailBox.Clear();
        PhoneBox.Clear();
        AddressBox.Clear();

        GenderBox.SelectedIndex = -1;
        BirthDatePicker.SelectedDate = null;

        StudentGrid.SelectedItem = null;
    }
}
