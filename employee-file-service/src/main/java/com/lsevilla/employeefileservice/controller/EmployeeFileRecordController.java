package com.lsevilla.employeefileservice.controller;

import java.time.LocalDateTime;
import java.util.List;

import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.PathVariable;
import org.springframework.web.bind.annotation.RequestMapping;
import org.springframework.web.bind.annotation.RestController;

import com.lsevilla.employeefileservice.model.EmployeeFileRecord;
import com.lsevilla.employeefileservice.response.ApiResponse;

@RestController
@RequestMapping("/api/employee-file-records")
public class EmployeeFileRecordController {
    
    @GetMapping("/user/{userId}")
    public ApiResponse<List<EmployeeFileRecord>> getRecordsByUserId(@PathVariable Long userId) {
        
        List<EmployeeFileRecord> records = List.of(
            new EmployeeFileRecord(
                1L,
                userId, 
                "PIP",
                "Performance Improvement Plan",
                "Employee placed on a 30-day performance improvement plan.",
                "OPEN",
                LocalDateTime.now()
            ),
            new EmployeeFileRecord(
                2L,
                userId,
                "PROMOTION_REVIEW",
                "Promotion Review",
                "Employee is being reviewed for a possible promotion.",
                "PENDING",
                LocalDateTime.now()
            )
        );

        return new ApiResponse<>(
            "success",
            200,
            "Employee file records retrieved successfully",
            records
        );
    }
}
