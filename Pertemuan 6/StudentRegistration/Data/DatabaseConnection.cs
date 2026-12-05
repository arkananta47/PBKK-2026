
using Microsoft.Data.SqlClient;

namespace StudentRegistration.Data;

public static class DatabaseConnection
{
    private static readonly string connectionString =
        @"Server=(localdb)\MSSQLLocalDB;
          Database=StudentRegistration;
          Trusted_Connection=True;
          TrustServerCertificate=True;";

    public static SqlConnection GetConnection()
    {
        return new SqlConnection(connectionString);
    }
}
