package com.smartfarm.app

import android.os.Bundle
import androidx.activity.ComponentActivity
import androidx.activity.compose.setContent
import androidx.compose.foundation.background
import androidx.compose.foundation.clickable
import androidx.compose.foundation.layout.*
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.lazy.items
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.filled.*
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.text.input.PasswordVisualTransformation
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp

private val Green = Color(0xFF174A43)
private val Bg = Color(0xFFF7F9F8)
private val Red = Color(0xFFC94B4B)

class MainActivity : ComponentActivity() {
    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        setContent { SmartFarmApp() }
    }
}

enum class Screen { LOGIN, REGISTER, FORGOT, DASHBOARD }

@Composable
fun SmartFarmApp() {
    var screen by remember { mutableStateOf(Screen.LOGIN) }

    MaterialTheme(
        colorScheme = lightColorScheme(
            primary = Green,
            background = Bg,
            surface = Color.White
        )
    ) {
        when (screen) {
            Screen.LOGIN -> LoginScreen(
                onLogin = { screen = Screen.DASHBOARD },
                onRegister = { screen = Screen.REGISTER },
                onForgot = { screen = Screen.FORGOT }
            )
            Screen.REGISTER -> RegisterScreen { screen = Screen.LOGIN }
            Screen.FORGOT -> ForgotScreen { screen = Screen.LOGIN }
            Screen.DASHBOARD -> DashboardScreen { screen = Screen.LOGIN }
        }
    }
}

@Composable
fun AuthCard(content: @Composable ColumnScope.() -> Unit) {
    Box(
        modifier = Modifier.fillMaxSize().background(Bg),
        contentAlignment = Alignment.Center
    ) {
        Card(
            modifier = Modifier.fillMaxWidth().padding(22.dp),
            shape = RoundedCornerShape(18.dp)
        ) {
            Column(
                modifier = Modifier.padding(22.dp),
                horizontalAlignment = Alignment.CenterHorizontally,
                content = content
            )
        }
    }
}

@Composable
fun LogoTitle(subtitle: String) {
    Icon(
        Icons.Default.Agriculture,
        contentDescription = null,
        tint = Green,
        modifier = Modifier.size(50.dp)
    )
    Spacer(Modifier.height(8.dp))
    Text("SmartFarm", fontSize = 25.sp, fontWeight = FontWeight.Bold, color = Green)
    Text(subtitle, fontSize = 12.sp, color = Color.Gray)
    Spacer(Modifier.height(22.dp))
}

@Composable
fun LoginScreen(onLogin: () -> Unit, onRegister: () -> Unit, onForgot: () -> Unit) {
    var email by remember { mutableStateOf("") }
    var password by remember { mutableStateOf("") }
    var remember by remember { mutableStateOf(false) }

    AuthCard {
        LogoTitle("Sistem Manajemen Pertanian Modern")
        OutlinedTextField(
            value = email, onValueChange = { email = it },
            label = { Text("Email") },
            leadingIcon = { Icon(Icons.Default.Email, null) },
            modifier = Modifier.fillMaxWidth()
        )
        Spacer(Modifier.height(12.dp))
        OutlinedTextField(
            value = password, onValueChange = { password = it },
            label = { Text("Password") },
            leadingIcon = { Icon(Icons.Default.Lock, null) },
            visualTransformation = PasswordVisualTransformation(),
            modifier = Modifier.fillMaxWidth()
        )
        Row(
            Modifier.fillMaxWidth(),
            horizontalArrangement = Arrangement.SpaceBetween,
            verticalAlignment = Alignment.CenterVertically
        ) {
            Row(verticalAlignment = Alignment.CenterVertically) {
                Checkbox(remember, { remember = it })
                Text("Ingat Saya", fontSize = 13.sp)
            }
            Text(
                "Lupa Password?",
                color = Green,
                fontSize = 13.sp,
                modifier = Modifier.clickable { onForgot() }
            )
        }
        Button(
            onClick = onLogin,
            modifier = Modifier.fillMaxWidth().height(50.dp),
            shape = RoundedCornerShape(8.dp)
        ) { Text("Login") }
        Spacer(Modifier.height(15.dp))
        Text("Belum punya akun?")
        Text(
            "Register",
            color = Green,
            fontWeight = FontWeight.Bold,
            modifier = Modifier.clickable { onRegister() }.padding(5.dp)
        )
    }
}

@Composable
fun RegisterScreen(onBack: () -> Unit) {
    var name by remember { mutableStateOf("") }
    var email by remember { mutableStateOf("") }
    var pass by remember { mutableStateOf("") }
    var confirm by remember { mutableStateOf("") }

    AuthCard {
        LogoTitle("Buat akun SmartFarm")
        OutlinedTextField(name, { name = it }, label = { Text("Full Name") }, modifier = Modifier.fillMaxWidth())
        Spacer(Modifier.height(10.dp))
        OutlinedTextField(email, { email = it }, label = { Text("Email") }, modifier = Modifier.fillMaxWidth())
        Spacer(Modifier.height(10.dp))
        OutlinedTextField(pass, { pass = it }, label = { Text("Password") }, visualTransformation = PasswordVisualTransformation(), modifier = Modifier.fillMaxWidth())
        Spacer(Modifier.height(10.dp))
        OutlinedTextField(confirm, { confirm = it }, label = { Text("Confirm Password") }, visualTransformation = PasswordVisualTransformation(), modifier = Modifier.fillMaxWidth())
        Spacer(Modifier.height(15.dp))
        Button(onClick = onBack, modifier = Modifier.fillMaxWidth().height(50.dp)) {
            Text("Register")
        }
        TextButton(onClick = onBack) { Text("Sudah punya akun? Login") }
    }
}

@Composable
fun ForgotScreen(onBack: () -> Unit) {
    var email by remember { mutableStateOf("") }

    AuthCard {
        LogoTitle("Masukkan email untuk reset password")
        OutlinedTextField(
            email, { email = it },
            label = { Text("Email") },
            leadingIcon = { Icon(Icons.Default.Email, null) },
            modifier = Modifier.fillMaxWidth()
        )
        Spacer(Modifier.height(15.dp))
        Button(onClick = onBack, modifier = Modifier.fillMaxWidth().height(50.dp)) {
            Text("Kirim Link Reset")
        }
        TextButton(onClick = onBack) {
            Text("← Kembali ke Login")
        }
    }
}

data class Stat(val title: String, val value: String, val note: String)

@Composable
fun DashboardScreen(onLogout: () -> Unit) {
    var selected by remember { mutableStateOf("Dashboard") }
    val menus = listOf(
        "Dashboard", "Tanaman", "Lahan", "Jadwal", "Monitoring",
        "Deteksi Penyakit AI", "Hama & Penyakit", "Riwayat",
        "Panen", "Laporan"
    )

    Row(Modifier.fillMaxSize().background(Bg)) {
        NavigationRail(
            modifier = Modifier.width(210.dp).fillMaxHeight()
        ) {
            Text(
                "🌱 SmartFarm",
                fontSize = 21.sp,
                fontWeight = FontWeight.Bold,
                color = Green,
                modifier = Modifier.padding(18.dp)
            )
            LazyColumn(Modifier.weight(1f)) {
                items(menus) { menu ->
                    NavigationDrawerItem(
                        label = { Text(menu, fontSize = 12.sp) },
                        selected = selected == menu,
                        onClick = { selected = menu },
                        modifier = Modifier.padding(horizontal = 8.dp, vertical = 2.dp)
                    )
                }
            }
            Text(
                "⚙ Pengaturan / Profil",
                modifier = Modifier.padding(15.dp),
                fontSize = 12.sp
            )
            TextButton(onClick = onLogout) {
                Text("Logout", color = Red)
            }
        }

        LazyColumn(
            modifier = Modifier.fillMaxSize().padding(24.dp),
            verticalArrangement = Arrangement.spacedBy(18.dp)
        ) {
            item {
                Text("OPERASIONAL PERTANIAN • REALTIME TELEMETRI", color = Green, fontSize = 12.sp)
                Text("Dashboard Utama", fontSize = 28.sp, fontWeight = FontWeight.Bold)
                Text("Ringkasan operasional dan kesehatan pertanian SmartFarm hari ini.", color = Color.Gray)
            }

            item {
                Row(
                    Modifier.fillMaxWidth(),
                    horizontalArrangement = Arrangement.spacedBy(12.dp)
                ) {
                    StatCard(Stat("TOTAL TANAMAN", "12,450", "+5.2% vs bulan lalu"))
                    StatCard(Stat("TOTAL LAHAN AKTIF", "24 Ha", "4 Sektor Aktif"))
                    StatCard(Stat("BUTUH TINDAKAN", "14 /2", "Tindakan Segera"), true)
                    StatCard(Stat("ESTIMASI PANEN", "8.5 Ton", "+12% Siklus panen"))
                }
            }

            item {
                Card(shape = RoundedCornerShape(14.dp)) {
                    Column(Modifier.padding(20.dp)) {
                        Text("METRIK AGRIKULTUR", color = Color.Gray, fontSize = 12.sp)
                        Text("Perkembangan Pertumbuhan Tanaman", fontWeight = FontWeight.Bold, fontSize = 18.sp)
                        Spacer(Modifier.height(18.dp))
                        Text("Sen     Sel     Rab     Kam     Jum     Sab     Min", color = Green)
                        Spacer(Modifier.height(15.dp))
                        Text("▁▂▃▄▅▆▇", fontSize = 42.sp, color = Green)
                        Text("Grafik pertumbuhan tanaman", color = Color.Gray)
                    }
                }
            }

            item {
                Card(
                    colors = CardDefaults.cardColors(containerColor = Color(0xFF0D7A4F)),
                    shape = RoundedCornerShape(14.dp)
                ) {
                    Column(Modifier.padding(22.dp)) {
                        Text("🤖 AI Plant Health", color = Color.White, fontWeight = FontWeight.Bold)
                        Text("SKOR KESEHATAN TOTAL", color = Color.White.copy(alpha = .8f), fontSize = 12.sp)
                        Text("92%", color = Color.White, fontSize = 38.sp, fontWeight = FontWeight.Bold)
                        Text("Status: Prima", color = Color.White)
                        Text("12.306 tanaman sehat teridentifikasi", color = Color.White.copy(alpha = .8f))
                    }
                }
            }
        }
    }
}

@Composable
fun StatCard(stat: Stat, danger: Boolean = false) {
    Card(
        modifier = Modifier.weight(1f),
        shape = RoundedCornerShape(12.dp)
    ) {
        Column(Modifier.padding(14.dp)) {
            Text(stat.title, fontSize = 10.sp, color = Color.Gray)
            Text(
                stat.value,
                fontSize = 25.sp,
                fontWeight = FontWeight.Bold,
                color = if (danger) Red else Color.DarkGray
            )
            Text(stat.note, fontSize = 10.sp, color = if (danger) Red else Green)
        }
    }
}
