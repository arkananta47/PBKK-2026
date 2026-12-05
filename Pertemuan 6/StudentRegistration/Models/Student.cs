
namespace StudentRegistration.Models;

public class Student
{
    public int Id { get; set; }
    public string NIM { get; set; } = "";
    public string Name { get; set; } = "";
    public string Email { get; set; } = "";
    public string? Phone { get; set; }
    public string? Gender { get; set; }
    public DateTime? BirthDate { get; set; }
    public string? Address { get; set; }
}
