
using Microsoft.Data.SqlClient;
using StudentRegistration.Data;
using StudentRegistration.Models;
using System.Data;

namespace StudentRegistration.Services;

public class StudentService
{
    public List<Student> GetAllStudents()
    {
        List<Student> students = new();

        using SqlConnection connection = DatabaseConnection.GetConnection();
        connection.Open();

        string query = "SELECT * FROM Students ORDER BY Id DESC";

        using SqlCommand command = new(query, connection);
        using SqlDataReader reader = command.ExecuteReader();

        while (reader.Read())
        {
            students.Add(new Student
            {
                Id = Convert.ToInt32(reader["Id"]),
                NIM = reader["NIM"].ToString()!,
                Name = reader["Name"].ToString()!,
                Email = reader["Email"].ToString()!,
                Phone = reader["Phone"] == DBNull.Value ? null : reader["Phone"].ToString(),
                Gender = reader["Gender"] == DBNull.Value ? null : reader["Gender"].ToString(),
                BirthDate = reader["BirthDate"] == DBNull.Value
                    ? null
                    : Convert.ToDateTime(reader["BirthDate"]),
                Address = reader["Address"] == DBNull.Value ? null : reader["Address"].ToString()
            });
        }

        return students;
    }

    public void AddStudent(Student student)
    {
        using SqlConnection connection = DatabaseConnection.GetConnection();
        connection.Open();

        string query = @"
            INSERT INTO Students
            (NIM, Name, Email, Phone, Gender, BirthDate, Address)
            VALUES
            (@NIM, @Name, @Email, @Phone, @Gender, @BirthDate, @Address)";

        using SqlCommand command = new(query, connection);

        AddParameters(command, student);

        command.ExecuteNonQuery();
    }

    public void UpdateStudent(Student student)
    {
        using SqlConnection connection = DatabaseConnection.GetConnection();
        connection.Open();

        string query = @"
            UPDATE Students
            SET NIM = @NIM,
                Name = @Name,
                Email = @Email,
                Phone = @Phone,
                Gender = @Gender,
                BirthDate = @BirthDate,
                Address = @Address
            WHERE Id = @Id";

        using SqlCommand command = new(query, connection);

        AddParameters(command, student);
        command.Parameters.Add("@Id", SqlDbType.Int).Value = student.Id;

        command.ExecuteNonQuery();
    }

    public void DeleteStudent(int id)
    {
        using SqlConnection connection = DatabaseConnection.GetConnection();
        connection.Open();

        string query = "DELETE FROM Students WHERE Id = @Id";

        using SqlCommand command = new(query, connection);
        command.Parameters.Add("@Id", SqlDbType.Int).Value = id;

        command.ExecuteNonQuery();
    }

    private static void AddParameters(SqlCommand command, Student student)
    {
        command.Parameters.Add("@NIM", SqlDbType.VarChar, 20).Value = student.NIM;
        command.Parameters.Add("@Name", SqlDbType.VarChar, 100).Value = student.Name;
        command.Parameters.Add("@Email", SqlDbType.VarChar, 100).Value = student.Email;

        command.Parameters.Add("@Phone", SqlDbType.VarChar, 20).Value =
            (object?)student.Phone ?? DBNull.Value;

        command.Parameters.Add("@Gender", SqlDbType.VarChar, 10).Value =
            (object?)student.Gender ?? DBNull.Value;

        command.Parameters.Add("@BirthDate", SqlDbType.Date).Value =
            (object?)student.BirthDate?.Date ?? DBNull.Value;

        command.Parameters.Add("@Address", SqlDbType.VarChar, 255).Value =
            (object?)student.Address ?? DBNull.Value;
    }
}
